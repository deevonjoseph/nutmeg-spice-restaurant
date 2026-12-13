# Web Design Final Project — Project Report

**Project:** Nutmeg & Spice — a restaurant website with a working login system, a database-driven
menu, a contact form that stores messages, and a public table-reservation page with real availability.

**Student:** Deevon Joseph
**Course:** Web Design
**Date:** December 2026

| | |
| --- | --- |
| **Live site** | https://nutmeg-spice.onrender.com |
| **Source code** | https://github.com/deevonjoseph/nutmeg-spice-restaurant |
| **Framework** | Laravel 13.45.0 on PHP 8.5.12 |
| **Database** | MySQL 8.4 on Aiven (managed, TLS); MariaDB 10.11.16 for local development |
| **Demo owner account** | `admin@nutmegspice.test` / `123` |
| **Demo member account** | `member@nutmegspice.test` / `123` |
| **Demo staff account** | `staff@nutmegspice.gd` / `123` |

---

## 1. Introduction and objectives

### 1.1 What the project is

The brief asks for a small business website built with HTML, CSS, JavaScript, PHP and MySQL, with a
working login system, a database-backed contact form, a responsive and accessible design, version
control through branches and pull requests, and public hosting.

I built the website for **Nutmeg & Spice**, a fictional Grenadian restaurant on the Carenage in
St. George's. The site has two sides:

- **The public side** — five pages (Home, About, Menu, Gallery, Contact), a single login / register
  page, and a table-reservation page. The five reading pages and the login page sit behind a login
  gate as the brief requires; reservations are the one documented exception, because a guest who
  wants a table should not have to create an account first.
- **The owner's side** — a dashboard where the restaurant's owner reads the messages the contact
  form collects, works the reservation book, and creates, edits or deletes dishes on the menu.

Nothing on the menu is hard-coded in the templates. Dishes come from MySQL, and the owner changes
them from the dashboard without touching the code. Reservations are stored the same way: a booking
made on the public page lands in the database and appears in the owner's reservation book.

### 1.2 Objectives

| # | Objective | Where it is met |
| --- | --- | --- |
| 1 | Four to five pages with consistent navigation and real content | § 4.2 — Home, About, Menu, Gallery, Contact |
| 2 | A working login system that visitors must pass through | § 4.6, § 6.2 — `auth` middleware, `redirectGuestsTo('/login')` |
| 3 | A contact form that stores messages in MySQL | § 5, § 6.2 — `messages` table, `ContactController` |
| 4 | A responsive, accessible design with transitions, tooltips and alt text | § 4.3, § 4.4 |
| 5 | JavaScript that adds real interaction, not decoration | § 4.5 — 14 features |
| 6 | PHP and MySQL used safely: prepared statements, hashed passwords | § 4.7 — Eloquent binding, bcrypt |
| 7 | A framework integrated properly (CMS or framework) | § 3.1 — Laravel with routes, controllers, models, migrations |
| 8 | Version control: feature branches, meaningful commits, pull requests | § 6.8 — a feature branch and a merged pull request for each phase |
| 9 | Public hosting with a working link | § 6.6, § 6.7 — Render (Docker) + Aiven MySQL |
| 10 | A report covering the project end to end | this document |

### 1.3 Scope

In scope: the five public pages, accounts and the login gate, the database-driven menu, the contact
form and its inbox, menu management, table reservations with live availability, the visual design,
and deployment.

Out of scope: online ordering and payments, email delivery of contact messages or booking
confirmations (the owner replies from their own mail client, which the inbox and the reservation book
link to), and multi-language support. These are noted in § 7.3 as the natural next steps.

---

## 2. Description of the business

### 2.1 The restaurant

**Nutmeg & Spice** is a family-run Grenadian restaurant on the Carenage in St. George's, the island's
capital. It serves the food people actually eat at home on Grenada — Oil Down, roti, stewed oxtail,
callaloo, macaroni pie, breadfruit — cooked slowly and served in a room that looks out over the
harbour. The kitchen is known for using the island's own spices: nutmeg, mace, cinnamon, bay, and
cocoa from the hills above Grand Etang.

Prices are in Eastern Caribbean dollars (EC$), the currency used in Grenada. The site's opening
hours are calculated in the `America/Grenada` timezone, so a visitor never sees "open now" because of
a server sitting in another country.

A note on honesty: the restaurant is fictional, created as the subject of this project. The
photographs are real, openly licensed pictures of Caribbean food and kitchens, credited in the README.

### 2.2 Customers and what they need

| Customer | What they arrive wanting | How the site answers |
| --- | --- | --- |
| A visitor planning dinner | "What do you serve, and how much is it?" | The Menu page, read from the database, with EC$ prices and photographs |
| A visitor checking the door | "Are you open tonight?" | Live open/closed badge on every page, computed in Grenada time |
| A diner wanting a table | "Can I book, and when are you free?" | The booking page — a date and a party size, then only the seating times that can still take the party |
| Someone with a question | "How do I reach you?" | The contact form — the message lands in the owner's inbox |
| A curious diner | "What is this place like?" | The About page and the Gallery |
| The owner | "Did anyone write to us? Who is booked in? What is on the menu?" | The dashboard, the inbox, the reservation book and menu management |
| A colleague on shift | "Who is coming in, is their table held, has this dish run out?" | The service board — today's covers, the reservation book with a code lookup, the "86" board and the shared inbox |

### 2.3 What the site must do for the business

1. **Show the menu accurately.** Prices change; dishes run out. The menu has to be editable by the
   owner in seconds, without a developer.
2. **Capture enquiries.** A phone number on a page gets forgotten. A stored message with a name, an
   address and a subject can be answered.
3. **Look like the room.** Warm, unhurried, Caribbean — not a generic template.
4. **Work on a phone.** Most people find a restaurant on a phone, often on a slow connection.
5. **Protect the owner's tools.** Only the owner may see messages or change the menu.
6. **Take table bookings.** A phone number and a contact form are not a booking system. Guests need
   to see which times are still free and ask for one, and the owner needs a book to confirm or cancel
   from — and the same table must never be sold twice.

### 2.4 Content

- **Menu** — four sections, sixteen dishes: five mains (Oil Down EC$28, Chicken Roti EC$22, Grilled
  Snapper EC$38, Curry Lambie EC$34, Stewed Oxtail EC$36), four sides, four drinks, three desserts.
- **Hours** — Monday to Saturday, 11:00 AM to 10:00 PM; closed Sunday. Reservations are taken in
  30-minute seatings: lunch from 11:30 AM to 2:30 PM and dinner from 5:30 PM to 9:30 PM (10:00 PM on
  Friday), Saturday 11:30 AM to 3:00 PM and 5:00 PM to 10:00 PM, up to 60 days ahead, for parties of
  up to twelve online.
- **Address** — the Carenage, St. George's, Grenada. A map link opens the location in the visitor's
  own maps application.
- **Photography** — twenty-five openly licensed photographs, credited in the README.

---

## 3. Technologies used

### 3.1 Why Laravel

The brief allows a framework, and names Laravel as one of the accepted choices. I used it for four
reasons that matter to this project specifically:

1. **Routing groups and middleware** let the login gate be declared once. Every protected page sits
   inside a group with `auth`, every owner page inside a group with `auth` + `admin`, and the one
   page a guest may use without an account — the booking page — sits in its own group with `throttle`
   but no `auth`. The exception lives in `routes/web.php` where it can be seen and explained, not
   buried in a controller.
2. **Migrations and seeders** make the database reproducible. A fresh clone runs
   `php artisan migrate --seed` and has the same five tables and sixteen dishes I tested against.
3. **Eloquent** binds every value as a parameter, so the SQL injection protection the rubric asks for
   is a property of the code, not a habit I have to maintain.
4. **Blade** escapes output by default (`{{ $dish->name }}`), so stored text from the contact form can
   never become markup on the inbox page.

### 3.2 Versions

| Component | Version | Role |
| --- | --- | --- |
| Laravel | 13.45.0 | Routing, controllers, Blade, Eloquent, validation, middleware |
| PHP | 8.5.12 | Runtime |
| MariaDB | 10.11.16 | Database (MySQL compatible) |
| Apache | 2.4 (XAMPP) | Web server |
| Composer | 2.11.3 | PHP dependency management |
| Bootstrap | 5.3.3 (self-hosted) | Responsive grid, alerts, pagination markup, utilities |
| jQuery | 3.7.1 (self-hosted, SRI-verified) | DOM helpers, Ajax submission |
| PHPUnit | 11.x | Automated tests |
| Git / GitHub | — | Version control, pull requests |
| Render | — | Free Docker web service, served over HTTPS (see § 6.6) |
| Aiven for MySQL | 8.4 | Managed database, TLS required (see § 6.6) |

### 3.3 Front end

The design is hand-written CSS in one file (`public/css/app.css`, 2,238 lines) organised into 27
numbered sections, with the whole palette and type scale defined as custom properties in a `:root`
block.

**Bootstrap 5.3.3** is also loaded, from the site's own `public/vendor` folder, and it is used rather
than decorative: the
responsive grid (`container`, `row`, `col-*`) carries the page structure, Bootstrap's alert component
provides the flash messages and their dismiss button, its paginator markup styles the inbox, and a
few utility classes (`mb-3`, `d-flex`, `w-100`) are used in the views. The brief lists Bootstrap as an
approved framework, and using its grid and components rather than reimplementing them was the
sensible choice for the time available.

The identity is not Bootstrap's, though. `app.css` is loaded **after** the framework and owns the
palette, typography, hero, dish cards, gallery, forms and dashboard, overriding Bootstrap's defaults
wherever the two meet — which is why the site does not look like a Bootstrap page. Laravel's
paginator is switched to Bootstrap-style markup (`Paginator::useBootstrapFive()`) so that the inbox
pager is styled by the same framework strictly as a component.

JavaScript is split between a small amount of vanilla code and jQuery, which the brief lists as
acceptable. jQuery is used where it genuinely helps — the Ajax contact submission and event
delegation on the inbox — and plain DOM APIs everywhere else.

Both libraries are served from the site's own `public/vendor` folder rather than a public CDN, and go
through the same content-hash helper as the site's own stylesheet and script (§ 6.5). A CDN script
that a network, a firewall or a browser extension declines to run leaves a page looking finished
while the JavaScript behind the booking card, the menus and the alerts is simply absent — a silent
failure a visitor cannot act on. Hosting the pinned copies ourselves removes that whole class of
failure, and a test fails if the libraries are ever pointed back at a CDN.

### 3.4 Tools

XAMPP supplies Apache, PHP and MariaDB on Windows. Composer installs Laravel and its dependencies.
VS Code (with the PowerShell terminal) is the editor. Git records each phase on its own branch, and
GitHub holds the remote, the pull requests and the issue-style PR descriptions. The published copy
runs on **Render** as a Docker web service, with the database on **Aiven for MySQL** (managed, TLS);
earlier versions used a **Railway** container with its managed MySQL, and before that a **Cloudflare
Quick Tunnel** driven by `cloudflared`, with an SSH fallback through `localhost.run` while Cloudflare
provisioning was rate-limited (§ 6.6).

---

## 4. Design and implementation

### 4.1 Visual design

The palette is drawn from the food and the island rather than from a UI kit:

| Token | Value | Use |
| --- | --- | --- |
| `--cream` | `#fbf6ec` | Page background |
| `--paper` | `#ffffff` | Cards, panels, forms |
| `--ink` | `#1e1712` | Body text |
| `--ink-soft` | `#5a4b3f` | Secondary text |
| `--spice` | `#b4441c` | Primary action, links, the accent that gives the site its heat |
| `--spice-dark` | `#8f3414` | Hover states |
| `--nutmeg` | `#8a5a2b` | Warm secondary accent |
| `--palm` | `#2f5d4f` | "Open now" state, quiet success |
| `--gold` | `#e0a106` | Small highlights, stars, the unread marker |
| `--line` | `#e4d9c7` | Borders and dividers |

The same tokens carry a second, dark palette. One attribute on `<html>` — `data-bs-theme="dark"`, set
by the switch in the navigation — swaps every token for a dark value, so the whole site repaints from
one block rather than from a second stylesheet. The handful of surfaces that named a colour directly
(the nav bar, the promo strip, the footer, the status pills, the booking slot chips and the filled
buttons) each get one dark rule beside it.

Typography pairs **Fraunces**, a warm display serif, for headings with **Inter** for body text, with
Georgia and the system UI fonts as fallbacks so the site still reads well if the webfonts are slow
or blocked. Headings are large and tight; body text is 1.65 line-height for comfortable reading.

Layout is a single centred column of at most 1,100px, broken by full-width bands: the hero, the
alternating page sections, and the footer. Cards use a 10px radius and one soft shadow, so the page
has depth without looking busy.

The site's one image mark is the nutmeg itself. `logo-nutmeg.jpg` sits in the navigation beside the
name and, cut into a circle and rasterised to 32px, 64px and 180px PNGs, is the icon a browser tab
and a phone home screen show — so the tab carries the same face as the page rather than a drawn
stand-in.

Motion is used sparingly, but the home page has one deliberate flourish. Its three gallery
photographs cross-fade to a second picture when the pointer rests on them — the snapper gives way to
fried plantain, the nutmeg and cocoa to sacks of island spice, the dining room to a breakfast plate.
Both photographs sit in the same rounded frame, with the second stacked over the first, so the grid
never reflows; only its opacity and a gentle scale change over 0.4s. It is pure CSS, so it adds no
JavaScript, and it stops under `prefers-reduced-motion`.

### 4.2 Information architecture

```
Login  ──►  Home  ──►  About / Menu / Gallery / Contact
              │
              └── Book a table  (open to anyone, no account needed)
              │
              ├── (member)  My bookings ──► the tables held under the account's own email
              │
              ├── (owner)   Dashboard ──► Overview ──► Inbox
              │                            ├─► Reservations
              │                            └─► Menu management
              │
              └── (staff)   Service board ──► Today
                                              ├─► Reservations (+ code lookup)
                                              ├─► The "86" board
                                              └─► Inbox
```

- **Navigation** is one sticky bar: the wordmark, six links (Home, About, Menu, Gallery, Book a table,
  Contact), the live open/closed badge, the light / dark switch, and either Sign in / Register or —
  once signed in — Sign out, with the member's **My bookings** link, the owner's **Dashboard** link
  carrying the unread count as a small badge, and the team's **Service board** link beside it.
- **Every page** has one `<h1>`, a section eyebrow, and a clear primary action, so a visitor always
  knows where they are and what to do next.
- **The menu** is grouped by section, each section headed by its name and description from the
  database, with an "All / Mains / Sides / Drinks / Desserts" filter above it.
- **The reservation page** is the one link a guest may follow without signing in: a date and a party
  size, then the times that can actually seat them, then the guest's name and address.
- **My bookings** is the member's own copy of the reservation book: every table reserved with the
  email they signed up with, split into what is coming up and what is past, each with the code to show
  at the door.
- **The dashboard** uses a sub-navigation (Overview, Inbox with a count, Reservations, Menu) so the
  owner can move between the jobs without going back through the site.
- **The service board** is the same idea for the floor: a sub-navigation (Today, Reservations, 86
  board, Inbox) and the same cards and tables, so a colleague reads a screen they already understand.
  It is reached only with an account on the restaurant's own email domain.

### 4.3 Responsive design

The structure comes from Bootstrap's responsive grid: pages use `container`, `row` and `col-*` so the
columns reflow at Bootstrap's own breakpoints, and the navigation uses Bootstrap's `navbar-expand-lg`
collapse, which becomes a menu button below 992px. Where a layout is a set of cards rather than a
grid of content — the gallery, dish cards, dashboard stat tiles — it uses `repeat(auto-fit,
minmax(…, 1fr))`, so the number of columns falls away on its own with the space available.

The project stylesheet then adds three narrow-screen rules of its own:

- **≤ 991.98px** — tighter navigation padding, since the links now stack in the collapsed panel.
- **≤ 767.98px** — each menu row keeps its dish photograph as a thumbnail on the left, with the name,
  description and price beside it, and section headings align to the top of their text.
- **≤ 575.98px** — the hero image becomes square, and the lightbox's prev/next buttons move from the
  sides of the screen to the bottom, within thumb reach.

The menu management table is wrapped in Bootstrap's `.table-responsive`, so a wide table scrolls
inside its own container instead of forcing the page wide. The three card grids (gallery, dish cards,
dashboard tiles) clamp their column minimum with `min(260px, 100%)` and its siblings, so a tile can
never be wider than the screen it sits on. Every page was measured at 280px, 320px, 360px, 390px,
414px, 540px, 768px, 834px, 1,024px, 1,280px, 1,440px, 1,920px and 2,560px: at no width did the page
scroll horizontally (measured inside the page, and again through the published address).

### 4.4 Accessibility

| Measure | Implementation |
| --- | --- |
| Skip link | "Skip to content" is the first focusable element on every page |
| Landmarks | `<header>`, `<nav aria-label>`, `<main id="main">`, `<footer>` |
| Focus visibility | A 3px `--gold` outline on every interactive element; never removed |
| Images | Every `<img>` has a descriptive `alt`, or `alt=""` when it is decorative beside a caption that already says the same thing |
| Forms | Every input has a real `<label>`; errors are announced through `role="alert"` blocks tied to the field |
| Tooltips | The opening-hours badge has a tooltip that both hover and keyboard focus open (`aria-describedby`) |
| Motion | `prefers-reduced-motion` disables the reveal animations, the home gallery's cross-fade and the scroll behaviour |
| Hover photographs | A home-gallery photo also swaps on keyboard focus; its second image is decorative (`alt=""`, `aria-hidden`) and the resting photo keeps its description |
| Colour | Body text on cream is ~14:1; the spice accent on white is ~5.3:1, above AA for normal text |
| Lightbox | Focus moves into the dialog, is trapped there, and returns to the thumbnail on close; Escape closes it |

### 4.5 JavaScript interactivity

`public/js/app.js` is organised into fourteen numbered sections, each in its own function or guarded
block so it only runs where its markup exists:

1. **Tooltips** — the opening-hours badge explains itself on hover and focus.
2. **Form validation** — a submit is checked in the browser first, invalid fields are focused in
   order, and messages appear under the field.
3. **Password match** — the registration form confirms the two passwords agree before sending.
4. **Flash auto-dismiss** — a success or error alert closes itself after six seconds through
   Bootstrap's own Alert API, so the reader is not left hunting for the close button.
5. **Smooth scroll** — in-page anchors (the "See the menu" button) glide rather than jump, and are
   instant when the reader prefers reduced motion.
6. **Reveal on scroll** — sections fade up once as they enter the viewport, using
   `IntersectionObserver` (no scroll listener, no layout thrash).
7. **Open status** — the badge is re-checked on a timer so a page left open overnight does not keep
   saying "Open now".
8. **Menu filter and search** — the All/Mains/Sides/Drinks/Desserts chips and a live text search
   narrow the menu without a page load; empty sections hide themselves, a status line reports "Showing
   7 of 16 dishes", and a reset link clears both filters.
9. **Lightbox** — a gallery photograph opens in a dialog with previous/next, captions, keyboard
   support and a focus trap.
10. **Ajax contact form** — the message is posted with jQuery's `$.ajax`, the server answers with
    JSON, and the reply replaces the form's status line; if JavaScript fails, the plain POST still
    works.
11. **Confirmations** — any form with `data-confirm` asks before it submits; used on every delete in
    the dashboard.
12. **Booking availability** — as the guest changes the date or the party size, the page asks
    `/book/availability` which seatings can still take that party and redraws the list, updating the
    hidden field the second form submits. With scripting off the first form reloads the page and the
    server renders the same list.
13. **Booking confirmation card** — the booking form is posted in the background with jQuery, the
    server answers with the reserved table's details, and a card opens over the page carrying the
    date, time and party size, so the guest sees a clear confirmation without the page moving. With
    scripting off the same form posts normally and the flash message at the top of the page says the
    same thing.
14. **Light / dark mode** — the switch in the navigation flips `data-bs-theme` on `<html>`, which
    repaints the whole site from the dark block in `css/app.css`. A small inline script in the head
    reads the remembered choice back **before the first paint**, so a returning visitor never sees the
    page flash light and then switch. A first visit always starts light.

One further behaviour comes from Bootstrap and is credited as such rather than reimplemented: the
mobile navigation menu (Bootstrap's collapse component, which manages `aria-expanded`).

### 4.6 PHP and Laravel implementation

**Routes** (`routes/web.php`, 36 application routes) are in five groups:

```php
Route::middleware('guest')->group(...);                       // login, register
Route::middleware('auth')->group(...);                        // home, about, menu, gallery, contact, my bookings, logout
Route::prefix('book')->name('book.')->group(...);             // reservations — the one public group, no auth
Route::prefix('admin')->name('admin.')
     ->middleware(['auth', 'admin'])->group(...);             // dashboard, inbox, reservations, menu CRUD
Route::prefix('staff')->name('staff.')
     ->middleware(['auth', 'staff'])->group(...);             // service board: today, reservations, 86 board, inbox
```

The booking group is deliberately outside `auth`: a guest has to be able to book a table without an
account, so that one exception is written where it can be seen — in the route file, with a comment —
rather than folded into a controller.

**Controllers** each own one job:

| Controller | Responsibility |
| --- | --- |
| `AuthController` | Sign in (with session regeneration), create an account on the same page (bcrypt hash, role derived from the address), sign out |
| `HomeController` | Featured dishes, the computed open status |
| `MenuController` | Available dishes grouped by section, ordered by each section's position |
| `ContactController` | Validate, store, and answer either with a redirect + flash or with JSON for Ajax |
| `PageController` | About and Gallery |
| `BookingController` | The public reservation page: draw the times, answer `/book/availability` with JSON, store a booking after re-checking the slot under a row lock |
| `MyBookingController` | The member's own tables: the reservations held under the signed-in address, split into what is coming up and what is past |
| `Admin\DashboardController` | Dish, message and reservation counts, the latest five messages, per-section counts, the next reservations |
| `Admin\MessageController` | Paginated inbox, read/unread toggle, delete |
| `Admin\BookingController` | The reservation book: upcoming / past / all, confirm or cancel a table, delete |
| `Admin\MenuItemController` | Index, create, store, edit, update, destroy — all validated |
| `Staff\DashboardController` | The day's covers, parties and next arrival, plus the outstanding jobs (pending requests, unreplied messages) |
| `Staff\BookingController` | The reservation book again, with a six-digit code lookup for the table a guest shows at the door, and confirm / release |
| `Staff\MenuController` | The "86" board: flip a dish's availability without leaving the floor |
| `Staff\MessageController` | The contact inbox with read and replied flags, so the team can share the job |

The booking logic that both the public page and the admin book depend on lives in one service,
`App\Services\BookingCalendar`, rather than in a controller: it owns the config (slot length, capacity,
party limits, opening windows), works out which seatings are still free on a date, and counts the
seats already taken. The public controller and the dashboard ask the same object the same question, so
the number a guest sees and the number the owner sees cannot drift apart.

The service board reuses that same service and the same models rather than a parallel copy: it reads
the reservations the public page wrote and writes the availability the public menu reads. What makes
it a *separate* interface is the gate, not a second implementation. `EnsureUserIsStaff` checks the
signed-in account on every `/staff` request, and the rule lives in `config/staff.php`
(`STAFF_EMAIL_DOMAIN`, default `nutmegspice.gd`) so that pointing the board at the real mailbox is one
environment change; a blank domain switches the rule off rather than matching everything. The owner
passes the gate too, so the same person can work either screen.

**Models** carry the relationships and the few bits of presentation logic that belong to the data:

- `MenuItem::formattedPrice()` prints `EC$19.50` when there are cents and `EC$28` when there are
  not. (An earlier version used `number_format($price, 0)` and printed EC$19.50 as EC$20 — caught in
  testing and fixed.)
- `Category::menuItems()` and `MenuItem::category()` define the foreign key; `Message::scopeUnread()`
  and `User::isAdmin()` keep the dashboard readable.
- `Booking::scopeActive()` hides cancelled rows (a cancelled booking frees its seats), `scopeUpcomingFirst()`
  orders the book by the date and time it will happen, and `formattedTime()` prints `18:30` as `6:30 PM`.

**Blade views** are split into a layout (`layouts/app.blade.php`) with named sections, page views,
auth views, and an `admin/` folder with its own partial navigation. The layout receives the unread
count from a **view composer** in `AppServiceProvider`, so the nav badge and the dashboard tab cost
one query per request rather than one per view.

**Validation** lives beside the write, in the controller, so every path to the database is checked.
The menu form, for example:

```php
$data = $request->validate([
    'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
    'name'        => ['required', 'string', 'min:2', 'max:80'],
    'description' => ['required', 'string', 'max:2000'],
    'price'       => ['required', 'numeric', 'min:0', 'max:9999'],
    'image'       => ['nullable', 'string', Rule::in(MenuItem::imageOptions())],
    'position'    => ['required', 'integer', 'min:0', 'max:999'],
    'is_available'=> ['required', 'boolean'],
]);
```

The photograph is chosen from a `Rule::in()` list built from the files already in `public/images`.
There is no upload path at all, so the server cannot be made to store an arbitrary file.

### 4.7 Security

| Risk | Control |
| --- | --- |
| Password theft | bcrypt through Laravel's `Hash` facade; plain passwords are never stored, logged or emailed |
| SQL injection | Eloquent/query builder binding on every query; no string-built SQL anywhere in the project |
| CSRF | `@csrf` on every form, checked by the `VerifyCsrfToken` middleware; the Ajax call sends the token in a header |
| Broken access control | `auth` on every site route, `admin` (a small middleware returning 403) on every dashboard route, `staff` on every service-board route; tested for guests, diners, staff and the owner |
| Role spoofing | A role is never taken from the request: registration derives it from the address through `User::roleForEmail()`, and `EnsureUserIsStaff` re-reads the signed-in account's role and domain on every request, so a diner cannot reach the board by editing a form |
| Session fixation | `$request->session()->regenerate()` after a successful sign-in |
| Stored XSS | Blade's `{{ }}` escapes by default; the inbox renders message bodies escaped |
| Mass assignment | Models declare `$fillable`; only those fields are ever written |
| Orphaned data | `restrictOnDelete()` on `menu_items.category_id` — a section with dishes cannot be deleted |
| Information leakage | Validation messages are field-specific and never echo back a password |
| Throttle collision | Each throttled route names its own counter (`throttle:10,1,login`, `throttle:30,1,availability`, and so on); without the name the framework keys every guest route on the visitor's address alone, so ordinary booking traffic could spend the sign-in allowance and lock a visitor out (§ 6.5) |
| Hosting | The public address is HTTPS at Render's edge (TLS terminated there, forwarded to the container); the database connection to Aiven is TLS-encrypted (`MYSQL_ATTR_SSL_CA`); cookies are `HttpOnly`, `SameSite=Lax` |

### 4.8 Code structure and file organisation

The repository follows Laravel's conventions rather than inventing a layout: `app/` for PHP,
`database/` for migrations, seeders and factories, `resources/views/` for templates, `public/` for
anything served directly, `routes/` for the URL map, `tests/` for the suites and `scripts/` for the
smoke test. Every migration and every non-obvious method carries a comment explaining *why* the code
is the way it is — for example why the role lives on the user row instead of in a second table, and
why the foreign key restricts rather than cascades.

Counts at the end of the project:

| Area | Files | Lines |
| --- | --- | --- |
| Controllers | 16 | ~1,136 |
| Models | 5 | ~354 |
| Migrations | 7 project + 3 framework | ~404 |
| Views | 30 | ~2,681 |
| CSS | 1 | 2,238 |
| JavaScript | 1 | 861 |
| Tests | 8 | ~1,220 |

---

## 5. Database design

### 5.1 Overview

The database is `nutmeg_spice`, on MariaDB 10.11 with `utf8mb4` so Grenadian names and accented text
store correctly. Five project tables carry the site's own data; Laravel adds `sessions`, `cache`,
`cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations` and `password_reset_tokens` for its
own machinery.

```
users                          categories
  id                             id
  name                           name
  email  (unique)                slug  (unique)
  password  (bcrypt)             description
  role  ('admin' | 'member' | 'staff')     position
  ...                            ...
                                    │ 1
                                    │
                                    │ many
                              menu_items
                                id
                                category_id  ──┐ foreign key, restrict on delete
                                name           │
                                description    │
                                price (8,2)    │
                                image          │
                                is_available   │
                                position       │
                                ...            │
                                    ▲──────────┘

messages          (independent of users: most senders have no account)
  id, name, email, subject, body, is_read, is_replied, created_at, updated_at

bookings          (also independent of users: a guest books without an account)
  id, name, email, phone, party_size, booking_date, booking_time,
      status ('pending' | 'confirmed' | 'cancelled'), notes, created_at, updated_at
```

### 5.2 Tables

**users** — one row per account.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint, PK, auto | |
| `name` | varchar(255) | Shown in the nav and on new messages |
| `email` | varchar(255), unique | The login identifier |
| `email_verified_at` | timestamp, nullable | Laravel's standard column, unused here |
| `password` | varchar(255) | bcrypt hash |
| `role` | varchar(20), default `member` | `admin`, `member` or `staff` |
| `remember_token` | varchar(100), nullable | Laravel's standard column |
| `created_at`, `updated_at` | timestamps | |

The role is a column rather than a roles table because a user has exactly one role, the site has no
other account attributes to normalise, and a join on every request would buy nothing. Registration
picks the role from the address (`User::roleForEmail()`): an address on the restaurant's own domain
becomes `staff`, anything else `member`, and an admin is made only by the seeder or by hand.

**categories** — the menu sections.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint, PK | |
| `name` | varchar(255) | Mains, Sides, Drinks, Desserts |
| `slug` | varchar(255), unique | Stable identifier for filtering |
| `description` | text, nullable | Printed under the section heading |
| `position` | int unsigned, default 0 | Controls section order |
| `created_at`, `updated_at` | timestamps | |

A separate table means the section name is stored once, a dish can never spell "Desserts" wrong, and
a new section can be added without a code change.

**menu_items** — one row per dish or drink.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint, PK | |
| `category_id` | bigint, FK → `categories.id`, **restrict on delete** | A dish cannot point at a missing section |
| `name` | varchar(255) | |
| `description` | text | |
| `price` | decimal(8,2) | Money as a decimal, never a float |
| `image` | varchar(255), nullable | Filename inside `public/images` |
| `is_available` | boolean, default 1 | Unchecked in the dashboard = hidden from the public menu |
| `position` | int unsigned, default 0 | Order within the section |
| `created_at`, `updated_at` | timestamps | |

`restrictOnDelete()` is deliberate. Deleting a section that still contains dishes should fail loudly
in the dashboard rather than silently remove or orphan the food.

**messages** — one row per contact-form submission.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint, PK | |
| `name` | varchar(255) | From the form (prefilled with the account's name) |
| `email` | varchar(255) | From the form |
| `subject` | varchar(255) | Short summary |
| `body` | text | The message |
| `is_read` | boolean, default 0 | Drives the unread badge |
| `is_replied` | boolean, default 0 | The second flag the service board sets, so the team can see which enquiries are answered |
| `created_at`, `updated_at` | timestamps | `created_at` orders the inbox |

`messages` is intentionally **not** keyed to `users`. Most people who write in have never registered,
and a message should survive the deletion of an account. The sender's name and address are stored
with the message itself, which is what makes the inbox usable by the owner alone.

**bookings** — one row per table request.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint, PK | |
| `reference` | varchar(6), unique | Six-digit code printed on the confirmation; how the staff board finds the table |
| `name` | varchar(255) | The guest's name, from the form |
| `email` | varchar(255) | Where the owner replies |
| `phone` | varchar(40) | Required on the form, so the owner can reach a guest on the day |
| `booking_date` | date | Stored as a plain date — no timezone conversion hidden in a column |
| `booking_time` | varchar(5) | A half-hour seating as `HH:MM`, e.g. `18:30` |
| `party_size` | unsigned smallint | Number of diners; bounded by config (1–12) |
| `notes` | text, nullable | Allergies, a high chair, a birthday |
| `status` | varchar(20), default `pending` | `pending`, `confirmed` or `cancelled` |
| `created_at`, `updated_at` | timestamps | `created_at` orders the book |

`bookings` is **not** keyed to `users` either, for the same reason messages are not: the whole point
of the public reservation page is that a guest books without an account. Like `messages`, the guest's
own name and address travel with the row.

The date and time are stored as a plain `date` and a plain time string, not as a converted UTC
timestamp. A booking is for "6:30 PM on the 14th at this restaurant", a fixed local fact; converting
it to UTC and back would only invite an off-by-a-timezone error, and the site pins the dining room to
`America/Grenada` in `config/bookings.php`.

### 5.3 Relationships and rules

| Relationship | Cardinality | Where enforced |
| --- | --- | --- |
| Category → MenuItem | one to many | `category_id` foreign key, `restrictOnDelete` |
| User → Message | none (by design) | — |
| User → Booking | none (by design) | — |
| User.role | one value per account | Column default `member`, set at registration by `roleForEmail()`, checked by `EnsureUserIsAdmin` and `EnsureUserIsStaff` |

Indexes exist on `users.email` (unique), `categories.slug` (unique), `menu_items.category_id` (the
foreign key), `bookings (booking_date, booking_time)` (the availability check counts the seats taken
at exactly that pair of columns), `bookings.status` (the book filters on it) and the primary keys. The
inbox orders by `created_at` on a table small enough that a further index would be noise; at volume
it would be the next index added.

**The one rule the database cannot enforce by itself** is "do not sell the same seat twice". A unique
key cannot express it, because a dozen parties share a seating; the rule is "the seats booked for a
slot must not exceed the room's capacity", which is arithmetic across rows. It is enforced in the
booking service inside a transaction: the row lock for the date is taken with `lockForUpdate()`, the
seats are counted under that lock, and the insert is refused if the party no longer fits. That is what
the "a slot cannot be overbooked" test in § 6.2 exercises, and it is the reason the availability check
runs twice — once to draw the page, once under the lock at the moment of writing.

### 5.4 Seed data

`MenuSeeder` writes the four sections and sixteen dishes with their prices and photographs;
`DemoUserSeeder` creates the three accounts — owner, diner and staff; `MessageSeeder` writes three realistic enquiries, one of
them unread, so the dashboard is not empty on a first visit. There is no booking seeder: a reservation
is something a guest creates, so the reservation book starts empty and fills as people use the public
page (the smoke test creates and removes one to prove the round trip).

```bash
php artisan migrate:fresh --seed
```

was run before each testing round, and the database was returned to exactly sixteen dishes, three
messages and three users at the end — every row a test created was deleted again.

---

## 6. Testing and deployment

### 6.1 Approach

Three layers, from cheapest to most realistic:

1. **68 PHPUnit feature tests** — the rules of the application, run against in-memory SQLite, in about
   a second.
2. **A Node smoke test** (`scripts/smoke-test.mjs`) — real HTTP against a running server, local or
   hosted, checking the same journeys a person would take, and cleaning up after itself.
3. **Browser testing** — the pages opened in a real browser at desktop and phone widths, checking
   layout, console errors, keyboard behaviour and the confirm dialogs.

### 6.2 Automated feature tests

`php artisan test` → **68 passed, 303 assertions**.

| Suite | Test | What it proves |
| --- | --- | --- |
| SiteGate | guest is sent to the login page | `/`, `/menu`, `/contact` → `/login` |
| SiteGate | the login page renders | the page loads with its Sign in heading |
| SiteGate | the login page carries the registration form | both the Sign in and Create an account forms appear on the one page |
| SiteGate | the registration URL shows the shared screen | `/register` reuses the same page, no duplicate view |
| SiteGate | a failed sign-in marks only the sign-in form | the create form is left clean |
| SiteGate | a failed registration marks only the create form | the sign-in form is left clean |
| SiteGate | a member can sign in | credentials accepted, authenticated |
| SiteGate | a wrong password is refused | error on `email`, still a guest |
| SiteGate | booking traffic does not spend the sign-in allowance | six calendar checks leave the login form able to refuse a password, not answer 429 |
| SiteGate | registration creates a member and signs them in | role stored as `member` |
| SiteGate | a weak password is refused | validation on `password` |
| SiteGate | signing out ends the session | `/logout` → `/login`, guest again |
| SiteGate | every page carries the light / dark switch | the shared layout ships the toggle and the pre-paint script that reads the remembered choice |
| ContactForm | a message is stored in the database | the row exists with its name and address |
| ContactForm | every field is required | four fields rejected, no row written |
| ContactForm | an Ajax submission returns JSON | 200 and "Thank you" |
| ContactForm | the form is prefilled | the signed-in name and email appear |
| AdminDashboard | a guest is sent to the login page | all three dashboard addresses |
| AdminDashboard | a member is refused | **403** on dashboard, menu and inbox |
| AdminDashboard | an admin sees the dashboard | heading and stat labels |
| AdminDashboard | the inbox lists messages and can mark them read | toggle writes `is_read` |
| AdminDashboard | an admin can delete a message | row gone |
| AdminDashboard | an admin can add a dish | stored, and visible on the public menu at EC$19.50 |
| AdminDashboard | an invalid dish is refused | bad section, name, price and position all rejected |
| AdminDashboard | an admin can edit a dish | new name, hidden, `EC$24` |
| AdminDashboard | an admin can delete a dish | row gone |
| Booking | the booking page is open without an account | `/book` → 200 for a guest, with no redirect to login |
| Booking | a guest can reserve a table | the row is stored with status `pending` and a six-digit reference |
| Booking | the Ajax booking answers with the confirmation details | 201 carrying the sentence and the reserved name, seats, time, date, party size and booking code for the card |
| Booking | the booking form posts the party size with the slot | the posted form carries the hidden party size beside the date, so a real browser cannot be refused as "party size is required" |
| Booking | the booking form carries a visible hint when no time is chosen | the page ships `data-booking-slot-error` with the wording "Please choose one of the times above", so an invalid submit says something rather than doing nothing |
| Booking | availability offers only times that can seat the party | a party bigger than the seats left is not offered that slot |
| Booking | a slot cannot be overbooked | a second booking that would push a seating past capacity is refused |
| Booking | cancelling a booking frees its seats | a cancelled row stops counting against its slot |
| Booking | a time we do not serve is refused | a slot outside the opening windows is rejected |
| Booking | required fields are validated | name, email, phone and party size are all required |
| Booking | an admin can manage reservations | confirm and cancel write the status, delete removes the row |
| Booking | a member cannot reach the reservation book | 403 on `/admin/bookings` |
| Booking | every booking gets a unique six-digit code | two rows get distinct `\d{6}` codes, and the label groups them in threes to be read aloud |
| Booking | the plain POST confirmation carries the booking code | the flash status contains the guest's grouped reference, so scripting-off guests see it too |
| Booking | the admin book shows the booking code | the reservation book prints the guest's code beside their name |
| StaffConsole | a guest is sent to the login page | all four service-board addresses |
| StaffConsole | a member is refused | **403** on the board, reservations, 86 board and inbox |
| StaffConsole | a staff account sees the service board | today's date, the guest's name and their grouped code |
| StaffConsole | the owner may also open the service board | the owner is not locked out of the floor screen |
| StaffConsole | the board finds a table by its code | a six-digit code lookup answers "Found a table" with the guest |
| StaffConsole | an unknown code is reported clearly | `000000` → "No booking matches the code 000000." |
| StaffConsole | a staff account can confirm and cancel a booking | status writes to `confirmed`, then `cancelled` |
| StaffConsole | an invalid status is refused | `eaten` rejected, row left `pending` |
| StaffConsole | the 86 board takes a dish off the public menu | flag flips, the public menu list drops to zero, pressing again restores it |
| StaffConsole | a staff account can flag a message read and replied | both flags write |
| StaffConsole | a company address registers as staff | `marcia@nutmegspice.gd` → `ROLE_STAFF`, redirected to the board |
| StaffConsole | an outside address registers as a member | `guest@example.com` → `ROLE_MEMBER` |
| StaffConsole | a staff sign-in lands on the service board | `/login` → `/staff` |
| StaffConsole | the role for an address follows the configured domain | case-insensitive match, `notnutmegspice.gd` refused, blank domain disables the rule |
| AssetVersioning | the stylesheet and script carry a content hash | the layout points at `css/app.css` and `js/app.js` with each file's own digest in the query string |
| AssetVersioning | the hash follows the file, not the request | two renders agree, and the value is the file's md5, not anything time-based |
| AssetVersioning | a missing asset still produces a usable URL | an unknown path falls back to a plain `asset()` URL instead of breaking the page |
| AssetVersioning | the JavaScript libraries are served from this site | the page points at `vendor/bootstrap-5.3.3.bundle.min.js` and `vendor/jquery-3.7.1.min.js`, named so a future edit that pulls them back off a CDN fails here, and both files exist in `public/` |
| MyBookings | a guest is asked to sign in | `/my-bookings` → `/login` for a visitor with no session |
| MyBookings | a member sees a reservation made with their address | the table's grouped code and status appear on the page |
| MyBookings | a member does not see another address's reservation | someone else's booking, and their address, never appear |
| MyBookings | the address match ignores letter case | a booking stored `diner@example.com` shows for a member signed in as `Diner@Example.com` |
| MyBookings | a member with no reservations is invited to book | the empty state reads "No tables booked yet" |
| ErrorPages | a missing page renders the branded 404 | an unknown address answers 404 with the site's own shell, the theme switch and the footer, not the framework's bare page |
| ErrorPages | a refused page renders the branded 403 | a signed-in diner opening `/staff` sees "This area is for the team" with its status |
| ErrorPages | the error page offers a route home | every error carries "Back to the home page" pointing at `/` |
| ErrorPages | every error view renders with the site shell | all six status views (403, 404, 419, 429, 500, 503) render their heading, status, theme switch and footer |

The suites run against SQLite in memory, and `phpunit.xml` gives them their own `APP_URL`
(`http://localhost`). Without that line, Laravel 13 builds test URLs from the application URL — which
in development includes the XAMPP subdirectory — and every test 404s. That debugging session is
recorded in § 6.5.

### 6.3 End-to-end smoke test

`node scripts/smoke-test.mjs` walks the whole site over HTTP with a cookie jar: the login gate, its
create-account form, a wrong password, signing in, all five pages, the menu contents, the contact form
both as a plain POST and as Ajax, the dashboard, the inbox, a full menu CRUD round-trip (create →
appears on the public menu → edit to hidden → delete → gone), the member's 403, and the four static
assets. It also takes the reservation journey the way a real guest does, **before** signing in — the
booking page loads without an account, the availability endpoint returns only times that can seat the
party, a booking is stored as a plain POST and a second one as the Ajax call that fills the
confirmation card (checking the 201 carries the guest's name, seats, time and date), the owner's book
is read for both rows and deletes them, and the page is re-read to prove they are gone — which is what
proves the one public page really is public. It then signs in a second time as a **staff** account and
checks the service board: the day's page, that a **diner is refused with a 403**, and that a table can
be found by the six-digit code a guest shows at the door.

It deletes the messages, the dish and the reservations it creates, so the demo data is untouched — and
it proves it: after deleting, it re-reads the inbox and the reservation book and passes only once the
rows it created are gone. Its own messages are found by their unique subject rather than their email,
because a proxy in front of the site rewrites addresses in the HTML (the bug in § 6.5); its own
reservation is found by the unique name it was booked under.

The same script takes a `BASE_URL`, which is how the hosted site is verified:

```bash
BASE_URL=https://nutmeg-spice.onrender.com node scripts/smoke-test.mjs
```

### 6.4 Manual and browser testing

| Area | Checked |
| --- | --- |
| Layout | All pages at 280, 320, 360, 390, 414, 768, 834, 1,024, 1,280, 1,440, 1,920 and 2,560px; no horizontal scroll at any width |
| Hover previews | Resting on — or tabbing to — each home-gallery photograph cross-fades it to its second picture; the resting photo's `alt` is unchanged and the second is hidden from assistive tech |
| Menu photos on phones | At 390px every dish row keeps its thumbnail on the left, beside the name, description and price, with no horizontal scroll |
| Console | Zero errors on every public page and every dashboard page |
| Navigation | Every link, the mobile menu button, the active state, sign out |
| Keyboard | Skip link, tab order through the nav and both forms, lightbox focus trap, Escape to close |
| Forms | Empty submit, bad email, short password, mismatched passwords, successful submit, error styling |
| Menu filter | Each button hides the right sections and updates `aria-pressed` |
| Lightbox | Open, next, previous, close, caption, focus returned to the thumbnail |
| Inbox | Read/unread toggle, pagination, delete confirm — and the confirm dialog cancelling the submit |
| Menu management | Create, edit, hide, delete; invalid price and section refused with messages under the fields |
| Booking page | Open as a guest; changing the date or party size redraws the availability list; a full slot is absent; a closed day offers nothing; an out-of-window date is refused; server-drawn list checked with JavaScript off |
| Booking confirmation | Submitting a request opens the confirmation card with the reserved date, time and party size; the page does not reload; with JavaScript off the same form posts normally and the flash alert confirms |
| My bookings | Signed in as the member, the page lists the tables held under their own address, split into **Coming up** and **Earlier visits**, each card carrying its code; a member with none sees the invite to book; the page reads cleanly in both the light and dark themes |
| Error pages | A deliberately wrong address and a diner opening `/staff` opened in a real browser: both render the site's own shell — brand, theme switch and footer — with the status drawn large, a plain-language heading and a way back; the page reads cleanly in both themes and adds no horizontal scroll |
| Overbooking | Two browsers on the same last table; the second submission is refused, the first is kept |
| Reservation book | Upcoming / past / all tabs, confirm, cancel (the seats reappear on the public list), delete behind a confirm |
| Roles | Guest → login (except `/book`), member → 403 on both the dashboard and the service board, staff → the board, admin → the dashboard and the board |
| Database | Every write confirmed in MariaDB with a `SELECT` after the action |

### 6.5 Bugs found and fixed

| Bug | Cause | Fix |
| --- | --- | --- |
| Every feature test returned 404 | Laravel 13 builds test URLs from `APP_URL`, which must contain the XAMPP subdirectory to work in the browser | Added a test-only `APP_URL=http://localhost` to `phpunit.xml` |
| A EC$19.50 dish printed as **EC$20** | `formattedPrice()` used `number_format($price, 0)` | Keep the cents; whole prices still print clean (EC$28) |
| The **New** badge stretched the height of the whole message card | The card is a flex container, and the default `align-items: stretch` stretched the badge | `align-items: flex-start` |
| Six menu photographs sat on the wrong dishes | Seeder images were assigned by order, not by what the picture shows | Re-matched each photograph to the dish it actually shows, and re-seeded |
| A gallery photograph's caption did not match the picture | Caption written before the image was chosen | Replaced with a photograph that matches the caption, credit updated |
| The inbox test failed intermittently | `MessageFactory` set `is_read` with a 30% random chance | Pinned `is_read => false` in the test |
| The "Add a dish" button crowded the page header | Button placed inside the header block | Moved below the dashboard sub-navigation |
| The smoke test reported a clean inbox but left two messages behind on the hosted site | Behind the Cloudflare tunnel, Cloudflare's email obfuscation rewrote every address in the HTML to a `/cdn-cgi/l/email-protection` link, so the test's email search matched nothing and its cleanup deleted nothing — yet it passed | Match each run's unique subject line instead of its email, and re-read the inbox to prove the messages are gone before the check can pass |
| The stale `ExampleTest` expected `/` to return 200 | The login gate now redirects `/` by design | Replaced with the three real suites |
| The gallery pushed a 280px screen 7px wide | `.gallery-grid` used a fixed `minmax(260px, 1fr)` — a 260px tile in a 265px viewport | Clamped the three card grids to `min(…, 100%)` so a tile can shrink with the screen (PR #10) |
| The extended smoke test kept reporting a deleted reservation as still present | Deleting in the dashboard redirects with a flash message that repeats the guest's name, and the next page load matched that flash text, not a lingering row | Consume the flash with a throwaway GET before re-reading the reservation book, then assert the row is genuinely gone |
| Adding a booking check to the smoke test pushed the login form into a 429 | Every throttled route used Laravel's unnamed form (`throttle:5,1`), whose counter is keyed on the visitor's address rather than the route — so booking and availability traffic shared the sign-in allowance of five | Gave each route its own named counter (`throttle:5,1,login`, `throttle:10,1,contact`, `throttle:30,1,availability`, `throttle:10,1,booking`) and added a test that six calendar checks leave the login form able to refuse a password |
| The extended smoke suite passed once, then failed on its second sign-in | The suite now signs in five times (guest booking, admin, member, staff, and a wrong password), which sits exactly on the `throttle:5,1,login` cap; a second run inside the same minute, or a shared office address, was refused before the suite ever reached the new checks | Raised the sign-in allowance to **ten a minute** (`throttle:10,1,login`) — still far below a password-guessing run, but enough to leave room for a retry and for the suite |
| The service board's 86 test asserted the wrong text | It looked for the dish name in the public menu after hiding it, but the console's own flash note still names the dish on the same page | Asserted the rendered list line — `Showing all 0 dishes.` — rather than the dish name |
| A guest on the hosted site reported **no confirmation card** after "Request this table" | The layout linked `css/app.css` and `js/app.js` with no version in the URL, so the browser kept the pre-feature script from its cache and the Ajax handler that fills the card never ran — even though the code was deployed | Serve both files with a content hash in the URL (`app/Support/AssetUrl.php`), so a changed file is a new URL and cannot be missed; three feature tests cover it |
| The booking controls wrapped the button onto its own line below desktop | The three fields split into 5 / 5 / 2 columns, leaving the button far too little room | Re-balanced the grid (5 / 3 / 4), so date, party size and the button share a row until the small breakpoint |
| The staff and owner reservation books squeezed the guest's note to a sliver | The six-digit code column pushed the table past its container, and the flexible note column collapsed to make room | Gave the bookings table a minimum width inside a scrolling wrapper, so notes keep their room |
| The dark theme's outline buttons kept a near-black label on a dark ground | Bootstrap's `.btn-outline-dark` sets `color` through its own custom property, so the site's dark palette never reached it | Overrode the button's colour and border under `[data-bs-theme="dark"]` in `css/app.css` |
| A booking request with no time chosen did **visibly nothing** | The offered times are invisible radio inputs on a `novalidate` form, so the browser did not step in and the page gave no clue why the button had no effect | The page now ships a hidden `[data-booking-slot-error]` hint that `js/app.js` reveals on an invalid submit (and styles the slot grid with `.is-invalid`), cleared the moment a time is chosen; a feature test asserts the hint is present (PR #39) |
| A network that blocks a public CDN would silently strip the site's JavaScript | jQuery and Bootstrap were loaded from `cdn.jsdelivr.net`/`code.jquery.com`, so a blocked or filtered request left a finished-looking page whose menus, booking card and alerts simply never ran — a failure a visitor cannot act on | Served pinned copies of both from the site's own `public/vendor` folder through the same content-hash helper, and added a test that fails if they are pointed back at a CDN (PR #38) |
| The one screen a visitor should never meet unbranded was the error page | No `resources/views/errors/` views existed, so a wrong address or a refused action fell through to the framework's own bare page: no brand, no navigation, no theme switch and no link back into the site | Added a shared error layout and one view per status (403, 404, 419, 429, 500, 503) that reuse the site's palette and the pre-paint theme read, plus four feature tests (PR #45) |
| The menu showed no dish photographs on a phone | The ≤767.98px rule set `display: none` on `.menu-item__image`, so every thumbnail vanished below 768px | Replaced the rule with a thumbnail-left layout that keeps the photo and places the name, description and price beside it (PR #57) |
| The theme switch sat flush against the last navigation button | The switch carried `ms-lg-0`, so it touched the Sign out (or Register) button with no gap at all | Gave it a `1rem` start margin at the `lg` breakpoint (`ms-lg-3`), so it reads as its own control (PR #56) |

### 6.6 Deployment

The site is published on **Render** as a free Docker web service, with its database on **Aiven for
MySQL** (managed MySQL 8.4; the connection requires TLS). Render builds the repository's `Dockerfile`
and serves the result over HTTPS at a stable address that does not change between deploys. The image
carries PHP 8.5 with the extensions Laravel and MySQL need (`pdo_mysql`, `mbstring`, `bcmath`, `zip`)
and the locked Composer dependencies. On boot it waits for MySQL, runs the migrations, seeds the demo
data — the seeders are idempotent, so a restart does not duplicate rows — and serves the application
on the port Render assigns. No Node build is required, because the layout loads Bootstrap and jQuery
from the site's own `public/vendor` folder and uses the committed `public/css/app.css` and
`public/js/app.js`, each served with a content hash in its URL so a deploy can never leave a browser
running a stale stylesheet or script (§ 6.5).

Steps taken:

1. Added a `Dockerfile` (PHP 8.5 + extensions + Composer) and a `render.yaml` Blueprint that builds
   it, health-checks `/login` and declares the environment variables.
2. Made trusted proxies configurable in `bootstrap/app.php` and set `TRUSTED_PROXIES=*`, so Render's
   edge proxy's `X-Forwarded-Proto` is honoured and generated links stay on `https://`.
3. Taught `config/database.php` to read an optional `MYSQL_ATTR_SSL_CA`, and committed Aiven's public
   project CA at `docker/certs/aiven-ca.pem`, so the TLS-required connection to Aiven verifies its
   certificate instead of being rejected.
4. Provisioned a free **Aiven for MySQL** service and a Render Blueprint from the repository URL, then
   set the application variables (`APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, the `DB_*` set,
   `MYSQL_ATTR_SSL_CA` and `TRUSTED_PROXIES`).
5. Set `APP_URL` to the service's HTTPS address so every generated link matched, then redeployed.
6. Verified the published site with the smoke test in § 6.3 and by hand (next section).

The image was proved before it ever reached the host: built locally and run against a real MySQL 8
container, where it migrated, seeded and passed the full smoke test of the day (the suite has since
grown to 49 checks — § 6.7). Because Aiven requires
TLS, the deployment adds `MYSQL_ATTR_SSL_CA` pointing at its committed CA; the published site was then
verified end-to-end (next section), which confirmed that moving host was a matter of setting variables
rather than rewriting config.

**Hosted URL:** https://nutmeg-spice.onrender.com

That URL is permanent for the life of the deployment: it is a Render service domain, not a tunnel, so
stopping or rebuilding the service does not change it. Render's free plan spins the instance down
after about fifteen idle minutes and wakes it on the next request, so the first visit after a quiet
period can take up to a minute — the dashboard says so on the service page. That is ample for a project
of this size, and the `Dockerfile`, `render.yaml` and the environment variable table in the README are
enough to reproduce the deployment from a clean account.

The database credentials and `APP_KEY` never enter the repository: `render.yaml` marks them
`sync: false`, so Render prompts for them when the Blueprint is created and stores them in the
dashboard. The only committed file is the **public** CA certificate, which is not a secret.

**Earlier attempts.** The first published version used a **Cloudflare Quick Tunnel**. It worked — the
login gate, pages, forms and CRUD all passed over its HTTPS address — but a Quick Tunnel lives only as
long as the `cloudflared` process and its hostname changes on restart. The application was then
containerised and moved to **Railway** (a `Dockerfile` plus `railway.json`) with Railway's managed
MySQL, which gave a permanent container URL; Render + Aiven later replaced it on the course's
recommended stack, reusing the same image. The move was boring because the risky parts — the
container, the environment-driven config and the trusted-proxy handling — had already run once on
Railway.

Two artefacts of the tunnel phase are still worth recording, because both produced real findings.
The first is a test bug: a tunnel proxy occasionally closes a reused keep-alive socket mid-response,
which made the Node smoke test fail with `UND_ERR_SOCKET`. The test now sends `Connection: close` and
retries **reads** only — never a POST, which could double-create a dish or a message.

The second is Cloudflare's **email obfuscation**. On the hosted site Cloudflare rewrote every address
in the HTML into a `/cdn-cgi/l/email-protection` link — markup that never appears on `localhost`. This
is exactly why the smoke test now finds its own messages by subject rather than by email (§ 6.5):
handed the obfuscated inbox page, an email search matches nothing, so a cleanup built on email would
silently do nothing.

### 6.7 Verification on the hosted address

Run against the public URL with the smoke test from § 6.3:

```
BASE_URL=https://nutmeg-spice.onrender.com node scripts/smoke-test.mjs
→ 49 checks, 0 failed
```

So the login gate, the shared sign-in / create-account screen, the five pages, the database-driven menu,
both contact-form paths, the public reservation page and its availability endpoint, the plain-POST and
Ajax confirmation paths of the booking form, the dashboard, the inbox, the reservation book, the full
menu CRUD round-trip, the member's 403 and the staff service board — its sign-in, its pages and the
six-digit code lookup — all behave identically
on the public address — over HTTPS, from the same application code.

During the tunnel phase, one run through the localhost.run fallback in a busy period reported 19
failures: every failing check was an error response from the tunnel itself (throttling), not from the
application, and the same script passed 29/29 on the next run with no code change. It is recorded
rather than hidden because it is a property of that free tunnel, not of the site — and it is the
clearest argument for moving to a permanent host.

The same journeys were walked by hand on the Render address: the redirect to login, signing in,
each page, a message written and found in the inbox, a dish added and seen on the public menu then
deleted, and — without signing in — a table booked on the reservation page, confirmed in the
reservation book, then cancelled so its seats returned to the public list. The pages were opened in a
real browser at desktop and phone widths with zero console errors, no horizontal overflow, and the
stylesheet, jQuery and webfonts all loading over HTTPS.

The **confirmation card**, the booking form's guidance and the member's own book were re-proved on the
hosted address after the last phase merged, on the browser the report was written from. Submitting the
form with no time chosen revealed the hint — "Please choose one of the times above — pick any that
still have seats." — and choosing a time cleared it; a real booking then submitted over Ajax opened the
card with a live six-digit code ("Your booking code is 277 286"). Signing in as that member and opening
`/my-bookings` listed the same table under **Coming up**, matched to the address they signed in with.
Both that row and an earlier probe row were then deleted from the owner's book, so the demo data was
left as it was found. The served HTML carries versioned asset URLs
(`css/app.css?v=9dcb0b6b01`, `js/app.js?v=48a46eadc6`) and serves jQuery and Bootstrap from the site's
own `public/vendor` folder — so a browser that had cached an earlier script now loads the current one,
and a CDN outage cannot strip the scripts behind the menus, the card and the alerts.

After the error pages merged (PR #45) the site was redeployed to the head of `main` and the two new
behaviours were re-checked on the hosted address rather than assumed: a deliberately wrong address
answered **404** with the site's own shell — the brand, the light/dark switch and the footer, and the
title "Page not found · Nutmeg & Spice" — instead of the framework's bare page, and the full smoke
test passed again on the public URL (`BASE_URL=https://nutmeg-spice.onrender.com node scripts/smoke-test.mjs`
→ 49 checks, 0 failed) against the newly deployed code.

After the gallery and menu phase merged (PR #57) the site was redeployed to the head of `main` and the
change was re-checked on the hosted address rather than assumed: signing in as the demo member and
resting on each home-gallery photograph cross-faded it to its second picture (the overlay's opacity
went from 0 to 1), and at a 390px phone width every dish row rendered its thumbnail on the left
instead of hiding it. The same smoke run (→ 49 checks, 0 failed) passed against the newly deployed
code.

### 6.8 Version control

Each phase was built on its own branch and merged through a pull request with a written description
of what it adds, what it fixes and how it was verified. The table lists them in order; the complete
history, including the small bookkeeping PRs that only record an earlier merge hash, is on GitHub.

| PR | Branch | Merge commit | What it delivered |
| --- | --- | --- | --- |
| #1 | `feat/database-schema` | `9013744` | Four migrations, models, factories, seeders for sixteen dishes, two accounts and three messages |
| #2 | `feat/auth` | `db1d478` | Login gate, registration, sessions, site layout, the CSS system, the first fourteen photographs |
| #3 | `feat/pages` | `91c0cbd` | Five pages, the database-driven menu, the gallery lightbox, the Ajax contact form |
| #4 | `feat/admin` | `cdd35ee` | Dashboard, inbox, menu CRUD, the admin middleware, 20 feature tests |
| #5 | `docs/report` | `06f0c7a` | This report and the README |
| #6 | `fix/smoke-test-cleanup` | `2f48b42` | Hardened the smoke test's cleanup: match messages by subject and verify they are gone, after Cloudflare's email obfuscation broke the email match |
| #7 | `docs/pr6-hash` | `de6207c` | Recorded the PR #6 merge commit in the version-control table |
| #8 | `feat/site-polish` | `45234d1` | Twelve-hour clocks, Google Maps links, the demo password simplified to `123`, a nutmeg logo in the navbar, and a photograph for every dish |
| #9 | `docs/pr8-hash` | `572ed6f` | Recorded the PR #8 merge commit in the version-control table |
| #10 | `fix/narrow-screen-grids` | `e6b264a` | Let the card grids shrink below their fixed minimum, so nothing overflows a 280px-wide screen |
| #11 | `chore/refresh-report-counts` | `5face06` | Reconciled every figure in this report with the shipped code, and removed a placeholder test that padded the test count |
| #12 | `docs/pr11-hash` | `a291039` | Recorded the PR #11 merge commit in the version-control table |
| #13 | `deploy/railway` | `12336bd` | `Dockerfile`, `railway.json`, env-driven trusted proxies and a MySQL variable fallback, so the site runs as a container on Railway with a managed database |
| #14 | `docs/tunnel-url` | `cd3dc68` | Pointed the live-site links at the current public address after the tunnel hostname changed |
| #15 | `docs/railway-live` | `68908a5` | Rewrote the deployment section around the Railway container, moved every live-site link to the permanent URL, and added the deployment guide and variable table to the README |
| #16 | `docs/pr15-hash` | `6f8229c` | Recorded the PR #15 merge commit in the version-control table |
| #17 | `feat/render-aiven-deploy` | `e90df92` | `render.yaml` Render Blueprint, Aiven's public CA committed at `docker/certs/aiven-ca.pem`, and an optional `MYSQL_ATTR_SSL_CA` in `config/database.php`, so the site runs on Render against a TLS-required Aiven MySQL |
| #18 | `docs/render-aiven-live` | `6de04d3` | Retargeted the report and README at the Render + Aiven deployment, and moved the live-site links to the permanent address |
| #19 | `feat/login-signup` | `af81b65` | Sign in and create an account on one page: the sign-up form joins the login view (register view deleted), errors are scoped per form, and the smoke suite grows to 30 checks |
| #20 | `docs/pr19-hash` | `c3edb1e` | Recorded the PR #18 and #19 merge commits in this table |
| #21 | `docs/verify-30` | `68eed7a` | Refreshed the live-verification section to the 30-check smoke run |
| #22 | `feat/booking` | `14ef812` | Public table reservations with live availability: the booking page, the availability service reading `config/bookings.php`, the owner's reservation book, the `bookings` table, 9 feature tests and a smoke suite grown to 37 checks |
| #23 | `docs/booking-hash` | `4c723b2` | Recorded the PR #22 merge commit in the version-control table |
| #24 | `fix/throttle-scopes` | `4f8305f` | Gave each throttled route its own counter, so booking and availability traffic can no longer spend the sign-in allowance (§ 6.5) |
| #25 | `feat/booking-popup` | `44d399b` | Booking confirmation card: the form is posted over Ajax, the store action answers with the reserved details, and a modal confirms the table without a reload — the plain-POST flash alert is kept for scripting off |
| #26 | `docs/booking-popup-hash` | `965b15c` | Recorded the PR #25 merge commit in the version-control table |
| #27 | `fix/booking-party-size` | `0a106c1` | Carried the party size into the posted booking form, so a real reservation is no longer refused as "party size is required", and remembered the chosen slot across an availability redraw |
| #28 | `docs/pr27-hash` | `81091a4` | Recorded the PR #27 merge commit in the version-control table |
| #29 | `feat/booking-reference` | `3e094c8` | Gave every reservation a unique six-digit booking code: generated on create, shown on the confirmation card, in the flash summary and in the owner's reservation book, with three feature tests |
| #30 | `feat/dark-mode` | `50887a5` | A light / dark switch in the navigation: one dark palette in `css/app.css`, a head script that restores the remembered choice before the first paint, and a layout test |
| #31 | `docs/phase1-2-features` | `da67e9b` | Recorded the reservation's six-digit booking code and the light / dark switch in this report and the README |
| #32 | `feat/staff-console` | `32ad4e6` | The **service board** — a second signed-in interface for the restaurant's own team (today's covers, the reservation book with a six-digit code lookup for the table a guest shows at the door, the "86" board, and the inbox with read and replied flags), gated by a company-email rule in `config/staff.php`, with 14 feature tests and a smoke suite grown to 48 checks |
| #33 | `docs/phase3-features` | `84e2ec9` | Recorded the service board and the company-email rule in this report and the README, and switched `bootstrap/app.php` to imported middleware names so Pint passes |
| #34 | `docs/pr33-hash` | `f372207` | Recorded the PR #33 merge commit in the version-control table |
| #35 | `fix/ux-pass` | `82356e2` | Stop stale caches hiding shipped features — the site's own stylesheet and script are now served with a content hash in the URL (`app/Support/AssetUrl.php`, three tests) — and tidy the booking row, the reservation books' note column and the dark-theme outline buttons |
| #36 | `docs/ux-pass` | `aca4cfd` | Recorded the UX pass in this report and the README: the content-hash asset fix and its tests, the confirmation card re-proved on the hosted address, the PR #34 and #35 rows, and the reconciled counts |
| #37 | `docs/pr36-hash` | `e8a2e9c` | Recorded the PR #36 merge commit in the version-control table |
| #38 | `chore/self-host-libraries` | `ec65745` | Served jQuery 3.7.1 and Bootstrap 5.3.3 from the site's own `public/vendor` folder instead of a public CDN, so a network that blocks the CDN cannot silently strip the booking card and the menus, with a fourth asset test that fails if the libraries are pointed back at a CDN |
| #39 | `fix/booking-validation-feedback` | `c0541a9` | Made an invalid booking submit say why: the times are invisible radios on a `novalidate` form, so submitting without one was doing visibly nothing; the page now reveals a "Please choose one of the times above" hint and marks the slot grid, cleared once a time is chosen, with a feature test |
| #40 | `feat/my-bookings` | `1666ad5` | Gave a signed-in member a **My bookings** page: the tables held under their own address, split into what is coming up and what is past, each with its code, matched case-insensitively against the address on the booking with no schema change, and five feature tests |
| #41 | `docs/my-bookings` | `e99a984` | Recorded the member **My bookings** page, the self-hosted Bootstrap and jQuery and the booking form's "choose a time" hint in this report and the README, and reconciled every figure with the shipped code (64 tests, 39 routes) |
| #42 | `docs/pr41-hash` | `e26a461` | Recorded the PR #41 merge commit in the version-control table |
| #43 | `docs/hosted-verification` | `4187528` | Refreshed § 6.7 after the hosted deploy: the booking form's "choose a time" hint, a fresh Ajax booking whose card carried code `277 286`, the member's `/my-bookings` page listing that table, the cleanup of both test rows, and the current versioned asset hashes |
| #44 | `docs/pr42-43-hash` | `188c98c` | Recorded the PR #42 and #43 merge commits in the version-control table |
| #45 | `fix/branded-error-pages` | `8e5df70` | Gave every error its own branded page during the look-and-feel pass: a shared error layout and one view per status (403, 404, 419, 429, 500, 503) that reuse the site's palette and its pre-paint theme read, draw the status large, and always offer a route home, with four feature tests |
| #46 | `docs/error-pages` | `6f4ed22` | Recorded the error pages and the look-and-feel pass in this report and the README, and reconciled every figure the fix moved (68 tests, 2,186 CSS lines in 27 sections) |
| #47 | `docs/pr46-hash` | `0136ca5` | Recorded the PR #46 merge commit in the version-control table |
| #48 | `docs/hosted-verification-2` | `2cb8b11` | Refreshed § 6.7 after the error-page deploy: the current asset hash (`css/app.css?v=bded21466b`) and the live re-check that a wrong address answers a branded 404 and the smoke test still passes 48/48 on the newly deployed code |
| #49 | `docs/pr47-48-hash` | `a0ac7d4` | Recorded the PR #47 and #48 merge commits in the version-control table |
| #50 | `feat/tab-icon` | `019d9ef` | Made the browser tab carry the restaurant's own logo: the nutmeg photograph rasterised to 32px / 64px PNGs and a 180px apple-touch-icon, served through the content-hash helper, replacing the drawn `favicon.svg` |
| #51 | `docs/pr50-hash` | `cf279d9` | Recorded the PR #49 and #50 merge commits in the version-control table |
| #52 | `docs/pr51-hash` | `55732ae` | Recorded the PR #51 merge commit in the version-control table |
| #53 | `feat/tab-icon-circle` | `ace3ff4` | Cut the tab icon into a circle: the 32px and 64px PNGs clipped with a transparent surround, the 180px home-screen icon a circle on the site's cream |
| #54 | `docs/pr53-hash` | `89a3fb2` | Recorded the PR #52 and #53 merge commits in the version-control table |
| #55 | `docs/pr54-hash` | `fd0150a` | Recorded the PR #54 merge commit in the version-control table |
| #56 | `fix/nav-theme-toggle-spacing` | `6fb5041` | Gave the navigation's theme switch a `1rem` gap from the Sign out / Register button it sat against (§ 6.5) |
| #57 | `feat/gallery-hover-and-mobile-menu-images` | `a5efd76` | Added the home gallery's hover photo swap and kept the dish thumbnails on phones (§ 4.1, § 4.3) |

Commit messages state the change and the reason, for example
`fix: put every menu photo on the dish it actually shows` and
`feat: add the login gate, registration and the site shell`.

---

## 7. Reflection and conclusion

### 7.1 What went well

**The database-first decision.** Writing the migrations, models and seeders before any page meant
the templates could be built against real data from the first day, and the menu page never had to be
rewritten when it stopped being mock data.

**Three locks instead of one.** Guests are sent to login, members get a 403 from the dashboard, and
diners are refused the service board. Splitting those ideas — "signed in", "allowed", and "allowed
*here*" — is a small thing in code (`auth`, `admin` and `staff`) but it is the difference between a
members' area, an owner's area and a staff area. The same middleware stayed reusable because the rule
it reads lives in config, not in the route file.

**Testing found real bugs, not just typos.** The EC$19.50 → EC$20 price error, the stretched badge
and the misplaced menu photographs were all caught by looking at the site rather than by reading the
code. The automated suites then locked those fixes in, so they cannot quietly come back.

**The design stayed consistent.** One stylesheet of our own, one set of tokens, one type pairing across
five public pages and every signed-in screen. Adding the dashboard, and then the service board, meant
reusing the existing cards, buttons and forms rather than inventing a second visual language — the
board is recognisably the same product as the site, which is the point.

### 7.2 Difficulties and what they cost

**The test-suite 404s** were the hardest hour of the project. Fifty-four tests would pass, the routes
existed in `route:list --env=testing`, and yet the kernel answered 404 to a route registered inside
the test itself. The cause was not routing at all: Laravel 13's test helpers build a URL from
`APP_URL`, and mine contained the XAMPP subdirectory. Reading `MakesHttpRequests::prepareUrlForRequest`
line by line is what found it. The lesson — when the framework lies to you, read the framework — is
worth more than the fix.

**The photographs** were a slow, unglamorous job. Unsplash blocked automated downloads, so I searched
Openverse, Flickr and Wikimedia for openly licensed Caribbean food, then spent a second pass matching
each picture to the dish it actually shows. Two dishes have no openly licensed photograph of the
finished plate that I could find; for those I show the ingredient the dish is built from — breadfruit
in coconut milk for Oil Down, and the bark and spices for Mauby — rather than a picture of a different
dish, which would have been dishonest.

**Deployment** began as a workaround: a Cloudflare Quick Tunnel whose hostname changed on every
restart and that lived only while the `cloudflared` process ran. Rather than ship a link that went
stale, I containerised the application and moved it to a managed host, first Railway and then the
course's recommended stack, Render with an Aiven MySQL database, so the submission link is stable.
Building the image and proving it against a real MySQL container before deploying is what kept each
move boring — the risky parts had already run once before the host saw them.

**Money as a decimal** taught me why floats should not touch prices. The formatter bug was a
two-character mistake with a visible, trust-damaging result on a restaurant menu.

**"Do not overbook a table" has no single-row answer.** Every other rule in the project was a column,
a foreign key or a validation rule — things a database or a form settles on its own. This one is
arithmetic across every booking in a slot, so a signed-in check is not enough: two people can pass the
check on the same last table a moment apart. The fix is a transaction that takes a row lock on the day,
counts the seats under that lock, and only then inserts — so the availability check runs a second time
at the instant of writing, not just when the page was drawn. Working that out is the part of the
project I understand best now.

### 7.3 What I would do differently, and what comes next

- **A custom domain.** The site has a stable Render URL now; pointing a domain at it would make the
  address the restaurant's own rather than a host's subdomain.
- **Email delivery.** The inbox works, but the owner only notices a message when they open the
  dashboard. A queued notification (`Mail::queue`) would push it to them; the existing `jobs` table
  is already there.
- **Email confirmation for reservations.** A guest sees a thank-you and the owner sees the request,
  but neither gets an automatic email. A queued notification would close that loop the same way it
  would for the contact form.
- **Editing the sections and hours.** The menu is editable; the four sections and the opening hours
  are not. The natural next step is a settings page for the owner.
- **Photo uploads.** Photographs are chosen from a fixed list on purpose. A safe upload would mean
  validating MIME type and dimensions, re-encoding the image, and storing it outside the web root.
- **A staging database.** Testing ran against the demo database, which is why every test cleans up
  after itself. A separate testing database would be tidier.
- **Browser tests in CI.** The smoke test is one `npm`-free script away from a GitHub Actions job;
  the feature tests should run on every pull request.

### 7.4 What I learned

1. **Structure is a feature.** The login gate, the admin guard, the validation and the money
   formatting are each a small amount of code in one place. The quality of the site comes from where
   that code lives, not from how much of it there is.
2. **A framework is a set of decisions already made.** Using Laravel's middleware, validation and
   Eloquent did not remove the need to understand security — it made the safe choice the easy one,
   which is the point.
3. **Test what a person does.** The most valuable checks were the boring journeys: a guest arriving,
   a message being written, a dish being hidden. Unit-testing a helper would not have found the
   problems that mattered.
4. **Content honesty matters.** A wrong price or an unrelated photograph is a lie on a restaurant
   site. Where no photograph of the dish itself existed, showing the ingredient it is built from was
   the honest choice; showing a different dish would not have been.

### 7.5 Conclusion

Nutmeg & Spice is a complete small-business website: five public pages behind a working login gate,
a menu that lives in MySQL and is edited from a dashboard, a contact form whose messages are stored,
read and answered, a public table-reservation page where a guest books against real availability —
with the room's capacity enforced under a lock so a table cannot be oversold — and an owner's
reservation book to confirm, cancel or delete from. It serves three audiences from one codebase: a
**diner** who books a table and writes in, the **owner** who edits the menu and works the reservation
book from the dashboard, and the restaurant's **own team**, who sign in with a company address and land
on a service board built for a shift — today's covers, the table a guest shows at the door found by its
six-digit code, an "86" board and a shared inbox. The design is responsive, accessible and specific
to the restaurant rather than to a template. It is built on Laravel with the security the brief asks
for — hashed passwords, bound queries, CSRF tokens, validation on every write, and three gates on the
behind-the-scenes tools — and it is
versioned phase by phase on feature branches merged through pull requests. The site is deployed and
verified over HTTPS at the address at the top of this report, and every claim in this document can be
checked against the repository, the test suites and the live site.
