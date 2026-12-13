#!/usr/bin/env node
/**
 * End-to-end smoke test for Nutmeg & Spice.
 *
 * Runs against any base URL, local or tunnelled:
 *
 *     node scripts/smoke-test.mjs                                  # Apache locally
 *     BASE_URL=https://example.trycloudflare.com node scripts/smoke-test.mjs
 *
 * No dependencies: Node 18+ has fetch. It exercises the login gate, the public
 * reservation page (the one page a guest may use without an account), every
 * gated page, both contact-form paths (plain and Ajax), the dashboard, the
 * inbox, the reservation book and the menu CRUD round-trip, then the service
 * board a colleague uses on shift (sign in, code lookup, refusal for a member),
 * then leaves the demo data exactly as it was (everything it creates is
 * deleted again).
 *
 * Exit code 0 when every check passes, 1 otherwise.
 */

const BASE = (process.env.BASE_URL ?? 'http://localhost/nutmeg-spice-restaurant/public').replace(/\/$/, '');
const ADMIN = { email: 'admin@nutmegspice.test', password: '123' };
const MEMBER = { email: 'member@nutmegspice.test', password: '123' };
const STAFF = { email: 'staff@nutmegspice.gd', password: '123' };

const jar = new Map();
const results = [];

function cookieHeader() {
  return [...jar.entries()].map(([k, v]) => `${k}=${v}`).join('; ');
}

function storeCookies(res) {
  for (const line of (res.headers.getSetCookie ? res.headers.getSetCookie() : [])) {
    const [pair] = line.split(';');
    const idx = pair.indexOf('=');
    if (idx > 0) jar.set(pair.slice(0, idx).trim(), pair.slice(idx + 1).trim());
  }
}

async function call(method, path, { body, headers = {} } = {}) {
  // Tunnels in front of the site sometimes drop a reused keep-alive socket
  // mid-response, so every request asks for a fresh connection and the few
  // network-level failures are retried. Application responses are never
  // retried: only transport errors.
  // Only reads are retried: replaying a POST that the server already handled
  // could create a second dish or a second message.
  const attempts = method === 'GET' ? 3 : 1;
  let lastError;
  for (let attempt = 1; attempt <= attempts; attempt++) {
    try {
      const res = await fetch(BASE + path, {
        method,
        redirect: 'manual',
        headers: {
          Cookie: cookieHeader(),
          Connection: 'close',
          ...(body ? { 'Content-Type': 'application/x-www-form-urlencoded' } : {}),
          ...headers,
        },
        body: body ? new URLSearchParams(body) : undefined,
      });
      storeCookies(res);
      return { status: res.status, location: res.headers.get('location'), text: await res.text() };
    } catch (error) {
      lastError = error;
      if (attempt < attempts) await new Promise((done) => setTimeout(done, 1500 * attempt));
    }
  }
  throw new Error(`${method} ${path} failed after ${attempts} attempt(s): ${lastError?.cause?.code ?? lastError?.message}`);
}

function check(name, ok, detail = '') {
  results.push({ name, ok: !!ok, detail });
}

function token(html) {
  return /name="_token" value="([^"]+)"/.exec(html)?.[1] ?? '';
}

async function signIn({ email, password }) {
  const page = await call('GET', '/login');
  return call('POST', '/login', { body: { _token: token(page.text), email, password } });
}

async function signOut() {
  const page = await call('GET', '/');
  return call('POST', '/logout', { body: { _token: token(page.text) } });
}

const stamp = Date.now();

const plainEmail = `smoke${stamp}@example.com`;
const ajaxEmail = `smoke-ajax-${stamp}@example.com`;
const plainSubject = `Smoke test ${stamp}`;
const ajaxSubject = `Ajax smoke test ${stamp}`;

// The two messages this run creates are found for cleanup by their unique
// subject, never by their email. When the site is reached through a tunnel,
// Cloudflare rewrites every address in the HTML into an obfuscated
// /cdn-cgi/l/email-protection link, so a search for the email text silently
// finds nothing. The subject line is rendered untouched.
const markers = [plainSubject, ajaxSubject];
const mine = (chunk) => markers.some((marker) => chunk.includes(marker));

// 1. The login gate
let r = await call('GET', '/');
check('guest is sent to the login page', r.status === 302 && r.location?.includes('/login'),
  `status ${r.status}`);

r = await call('GET', '/login');
check('login page renders', r.status === 200 && r.text.includes('Sign in'), `status ${r.status}`);
const loginHtml = r.text;

check('login page also offers account creation',
  loginHtml.includes('Create an account') && loginHtml.includes('name="password_confirmation"'),
  'sign in and create account share one screen');

r = await call('POST', '/login', { body: { _token: token(loginHtml), ...ADMIN, password: 'wrong' } });
check('wrong password is refused', r.status === 302 && r.location?.includes('/login'), `status ${r.status}`);

// 2. Reservations, the one page a guest may use without an account
r = await call('GET', '/book');
check('a guest can open the booking page', r.status === 200 && r.text.includes('Book a table'),
  `status ${r.status}`);
const bookToken = token(r.text);

// Find an open day in the next week by asking the same availability endpoint
// the page's JavaScript calls. A closed day (Sunday) simply answers with no
// times, so the walk moves on until one has them.
let bookingDate = null;
let bookingSlots = null;
for (let day = 2; day <= 9 && !bookingDate; day++) {
  const candidate = new Date(Date.now() + day * 86400000).toISOString().slice(0, 10);
  r = await call('GET', `/book/availability?booking_date=${candidate}&party_size=2`);
  let data = null;
  try { data = JSON.parse(r.text); } catch {}
  if (data?.slots?.length) {
    bookingDate = candidate;
    bookingSlots = data.slots;
  }
}
check('availability offers only open times',
  r.status === 200 && !!bookingDate && bookingSlots.every((slot) => typeof slot.seats_left === 'number' && slot.seats_left >= 2),
  bookingDate ? `${bookingSlots.length} times on ${bookingDate}` : 'no open day found');

// The booking this run creates is found for cleanup by its unique name. Like
// the inbox, the reservation book is read by a marker the tunnel cannot
// rewrite, so a proxy that obfuscates the guest's email does not hide the row.
const bookingName = `Smoke Booking ${stamp}`;
r = await call('POST', '/book', {
  body: {
    _token: bookToken, name: bookingName, email: `smoke-booking-${stamp}@example.com`,
    phone: '+1 (473) 440-0000', booking_date: bookingDate, booking_time: bookingSlots?.[0]?.time,
    party_size: '2', notes: 'Created by the automated smoke test.',
  },
});
check('a guest can request a table', r.status === 302, `status ${r.status}`);

// The booking form is normally answered in the background, and the response
// opens the confirmation card. The Ajax contract is checked against the live
// server here too. This second row is cleaned up with the plain one below.
const bookingAjaxName = `Smoke Ajax Booking ${stamp}`;
r = await call('POST', '/book', {
  headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
  body: {
    _token: bookToken, name: bookingAjaxName, email: `smoke-booking-ajax-${stamp}@example.com`,
    phone: '+1 (473) 440-0000', booking_date: bookingDate,
    booking_time: bookingSlots?.[1]?.time ?? bookingSlots?.[0]?.time,
    party_size: '2', notes: 'Created by the automated smoke test.',
  },
});
let bookingJson = null;
try { bookingJson = JSON.parse(r.text); } catch {}
check('the ajax booking answers with json', r.status === 201, `status ${r.status}`);
check('the confirmation carries the reservation details',
  bookingJson?.booking?.name === bookingAjaxName
    && bookingJson?.booking?.seats === 'Table for 2'
    && typeof bookingJson?.booking?.time === 'string'
    && typeof bookingJson?.booking?.date === 'string'
    && /Thank you/.test(bookingJson?.status ?? ''),
  'name, seats, time, date and the sentence');

// 3. Every page loads once signed in
r = await call('POST', '/login', { body: { _token: token(loginHtml), ...ADMIN } });
check('admin signs in', r.status === 302, `status ${r.status}`);

for (const page of ['/', '/about', '/menu', '/gallery', '/contact']) {
  r = await call('GET', page);
  check(`page ${page} loads`, r.status === 200 && r.text.includes('</nav>'), `status ${r.status}`);
}

r = await call('GET', '/menu');
check('menu is read from the database',
  ['Oil Down', 'Chicken Roti', 'Nutmeg Ice Cream', 'EC$'].every((s) => r.text.includes(s)));

// 4. The contact form stores both a plain and an Ajax message
r = await call('GET', '/contact');
r = await call('POST', '/contact', {
  body: {
    _token: token(r.text), name: 'Smoke Test', email: plainEmail,
    subject: plainSubject,
    body: 'This message was written by the automated smoke test to confirm the form stores what it sends.',
  },
});
check('contact form stores a message', r.status === 302 && r.location?.includes('/contact'), `status ${r.status}`);

r = await call('GET', '/contact');
r = await call('POST', '/contact', {
  body: {
    _token: token(r.text), name: 'Smoke Test', email: ajaxEmail,
    subject: ajaxSubject, body: 'Sent over Ajax by the automated smoke test.',
  },
  headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
});
let json = null;
try { json = JSON.parse(r.text); } catch {}
check('ajax contact answers with json', r.status === 200 && /Thank you/.test(json?.status ?? ''),
  `status ${r.status}`);

// 5. The dashboard and its two sections
r = await call('GET', '/admin');
check('dashboard loads', r.status === 200 && r.text.includes('The kitchen at a glance'), `status ${r.status}`);

r = await call('GET', '/admin/messages');
check('inbox loads', r.status === 200 && r.text.includes('The inbox'), `status ${r.status}`);

// Remove the two messages this run just wrote, so the demo inbox is left
// exactly as it was found. Two things make this honest rather than hopeful:
// the run's own subjects are the only things matched, and after deleting, the
// inbox is re-read to confirm they are gone. `cleaned` is true only once both
// created messages have been observed and then seen to be absent — so a page
// that quietly hides them (a truncated read, or an email-obfuscating proxy)
// fails the check instead of passing it. Each read carries a unique query
// string so no intermediate cache can answer with a stale list.
let seen = 0;
let cleaned = false;

for (let round = 1; round <= 4 && !cleaned; round++) {
  const page = await call('GET', `/admin/messages?probe=${stamp}-${round}`);
  const pageToken = token(page.text);
  const pending = page.text
    .split('<article class="admin-message')
    .slice(1)
    .map((chunk) => ({
      id: /\/admin\/messages\/(\d+)\/read/.exec(chunk)?.[1],
      mine: mine(chunk),
    }))
    .filter((entry) => entry.id && entry.mine);

  seen += pending.length;

  for (const entry of pending) {
    await call('POST', `/admin/messages/${entry.id}`, {
      body: { _token: pageToken, _method: 'DELETE' },
    });
  }

  const after = await call('GET', `/admin/messages?probe=${stamp}-${round}-verify`);
  const left = after.text
    .split('<article class="admin-message')
    .slice(1)
    .filter((chunk) => mine(chunk));

  cleaned = left.length === 0 && seen >= 2;
}

check('test messages are cleaned up', cleaned, `created 2, saw ${seen}`);

// The reservations the guest made in step 2 are sitting in the owner's book.
// Read across a few pages so a busy book cannot hide a row, delete each, and
// confirm they are gone — the demo book is left as it was found.
r = await call('GET', `/admin/bookings?view=all&probe=${stamp}`);
check('reservation book loads', r.status === 200 && r.text.includes('The reservation book'), `status ${r.status}`);
check('the guest bookings appear in the book',
  r.text.includes(bookingName) && r.text.includes(bookingAjaxName));

const deleteBooking = async (name) => {
  let id = null;
  let page = r;
  for (let pageNo = 1; pageNo <= 3 && !id; pageNo++) {
    page = await call('GET', `/admin/bookings?view=all&probe=${stamp}-${pageNo}`);
    const start = page.text.indexOf(name);
    if (start >= 0) {
      id = /\/admin\/bookings\/(\d+)\/status/.exec(page.text.slice(start))?.[1];
    }
  }

  if (id) {
    await call('POST', `/admin/bookings/${id}`, { body: { _token: token(page.text), _method: 'DELETE' } });
  }

  return !!id;
};

const deletedPlain = await deleteBooking(bookingName);
const deletedAjax = await deleteBooking(bookingAjaxName);
check('both bookings have a management action', deletedPlain && deletedAjax);

// The delete leaves a confirmation flash carrying the guest's name, and the
// next GET renders it. Read once to spend the flash, then read again to check
// the rows are really gone rather than the flash wording them back in.
await call('GET', `/admin/bookings?view=all&consume=${stamp}`);

r = await call('GET', `/admin/bookings?view=all&probe=${stamp}-verify`);
check('the test bookings are cleaned up',
  !r.text.includes(bookingName) && !r.text.includes(bookingAjaxName));

// 6. Menu CRUD round-trip, cleaned up afterwards
const dishName = `Smoke Dish ${stamp}`;
r = await call('GET', '/admin/menu/create');
r = await call('POST', '/admin/menu', {
  body: {
    _token: token(r.text), category_id: '1', name: dishName,
    description: 'Created by the smoke test.', price: '19.5',
    image: 'menu-roti.jpg', position: '99', is_available: '1',
  },
});
check('dish is created', r.status === 302 && r.location?.includes('/admin/menu'), `status ${r.status}`);

r = await call('GET', '/menu');
// Look for the dish's heading, not just the text: the confirmation flash also
// mentions the name, so a bare includes() would pass on the wrong evidence.
const dishHeading = `class="menu-item__name">${dishName}</h3>`;
check('dish appears on the public menu', r.text.includes(dishHeading) && r.text.includes('EC$19.50'));

r = await call('GET', '/admin/menu');
const rowStart = r.text.indexOf(dishName);
const idMatch = /\/admin\/menu\/(\d+)\/edit/.exec(rowStart >= 0 ? r.text.slice(rowStart) : '');
check('dish has an edit link', !!idMatch);
const dishId = idMatch?.[1];

r = await call('GET', `/admin/menu/${dishId}/edit`);
check('edit form is pre-filled', r.status === 200 && r.text.includes(dishName), `status ${r.status}`);

r = await call('POST', `/admin/menu/${dishId}`, {
  body: {
    _token: token(r.text), _method: 'PUT', category_id: '1', name: dishName,
    description: 'Updated by the smoke test.', price: '24', image: '', position: '99', is_available: '0',
  },
});
check('dish is updated', r.status === 302, `status ${r.status}`);

r = await call('GET', '/admin/menu');
check('dish shows as hidden', r.text.includes('EC$24') && r.text.includes('Hidden'));

r = await call('POST', `/admin/menu/${dishId}`, { body: { _token: token(r.text), _method: 'DELETE' } });
check('dish is deleted', r.status === 302, `status ${r.status}`);

r = await call('GET', '/menu');
check('deleted dish is gone from the public menu', !r.text.includes(dishHeading));

// 7. Role checks
await signOut();
r = await signIn(MEMBER);
check('member signs in', r.status === 302, `status ${r.status}`);
r = await call('GET', '/admin');
check('member is refused the dashboard', r.status === 403, `status ${r.status}`);
r = await call('GET', '/staff');
check('member is refused the service board', r.status === 403, `status ${r.status}`);

await signOut();

// 8. The service board, used the way a colleague would use it at the door.
// First a guest leaves one clean booking whose six-digit code the board will
// search for; it is cleaned up as the owner at the end of this section.
const staffBookingName = `Smoke Staff Lookup ${stamp}`;
let staffCode = null;
{
  const page = await call('GET', '/book');
  const res = await call('POST', '/book', {
    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    body: {
      _token: token(page.text), name: staffBookingName, email: `smoke-staff-${stamp}@example.com`,
      phone: '+1 (473) 440-0000', booking_date: bookingDate,
      booking_time: bookingSlots?.[0]?.time, party_size: '2',
      notes: 'Created by the automated smoke test for the staff lookup.',
    },
  });
  try { staffCode = JSON.parse(res.text).booking.reference; } catch {}
}

r = await signIn(STAFF);
check('staff signs in and lands on the service board',
  r.status === 302 && r.location?.includes('/staff'), `status ${r.status} -> ${r.location}`);

r = await call('GET', '/staff');
// Blade escapes the ampersand, so the heading arrives as "&amp;".
check('the service board loads', r.status === 200 && r.text.includes('Today at Nutmeg &amp; Spice'),
  `status ${r.status}`);

for (const page of ['/staff/bookings', '/staff/menu', '/staff/messages']) {
  r = await call('GET', page);
  check(`service board page ${page} loads`, r.status === 200, `status ${r.status}`);
}

// The code a guest shows at the door jumps straight to their table.
r = await call('GET', `/staff/bookings?code=${staffCode}`);
check('the board finds a table by its six-digit code',
  r.status === 200 && r.text.includes('Found a table') && r.text.includes(staffBookingName),
  `code ${staffCode}`);

// Clean the lookup booking up as the owner, then confirm it is gone.
await signOut();
await signIn(ADMIN);
r = await call('GET', `/admin/bookings?view=all&probe=${stamp}-staff`);
check('the staff-lookup booking has a management action', await deleteBooking(staffBookingName));
await call('GET', `/admin/bookings?view=all&consume=${stamp}-staff`);
r = await call('GET', `/admin/bookings?view=all&probe=${stamp}-staff-verify`);
check('the staff-lookup booking is cleaned up', !r.text.includes(staffBookingName));

await signOut();

// 9. Static assets
for (const asset of ['/css/app.css', '/js/app.js', '/images/hero.jpg', '/images/favicon.png', '/images/logo-nutmeg.jpg']) {
  r = await call('GET', asset);
  check(`asset ${asset}`, r.status === 200, `status ${r.status}`);
}

const failed = results.filter((x) => !x.ok);
for (const item of results) {
  console.log(`${item.ok ? 'PASS' : 'FAIL'}  ${item.name}${item.detail ? '  — ' + item.detail : ''}`);
}
console.log(`\n${results.length} checks, ${failed.length} failed  (${BASE})`);
process.exit(failed.length ? 1 : 0);
