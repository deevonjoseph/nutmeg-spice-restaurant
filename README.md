# Nutmeg & Spice — restaurant website

A full-stack restaurant website for a fictional Grenadian kitchen on the Carenage in St. George's.
Built with Laravel 13 and MySQL for the Web Design final project (2026).

**Live site:** https://nutmeg-spice.onrender.com
**Database:** Aiven for MySQL 8.4 (managed, TLS) — see [Deployment](#deployment)

| Demo account | Email | Password |
| --- | --- | --- |
| Owner (admin) | `admin@nutmegspice.test` | `123` |
| Guest diner (member) | `member@nutmegspice.test` | `123` |
| Staff (service board) | `staff@nutmegspice.gd` | `123` |

The site is behind a login gate, as the brief requires: every public page redirects to `/login`
until you sign in, and only an `admin` account sees the dashboard. Table reservations are the one
deliberate exception — a guest should not have to make an account to book a table — so `/book` is
open to anyone.

There are three kinds of account. A **diner** sees the public site. An account on the restaurant's
own email domain — `nutmegspice.gd`, set in [`config/staff.php`](config/staff.php) — is **staff** and
lands on a service board instead: the day's bookings, a code lookup, the "86" board and the inbox.
The **owner** keeps the dashboard. The owner may open the staff board as well, but a staff account
cannot open the owner's dashboard.

---

## What the site does

### Public pages (all signed in, except Book a table)

| Page | What is on it |
| --- | --- |
| **Home** `/` | Hero, the kitchen's story in three facts, today's opening hours computed live in `America/Grenada`, three featured dishes read from the database, a strip of gallery photographs that cross-fade to a second picture on hover or keyboard focus, and a call to action |
| **About** `/about` | The restaurant's story, its values, and the people behind the pass |
| **Menu** `/menu` | All four sections (Mains, Sides, Drinks, Desserts) read from the database, each dish with its photograph, filtered by section with JavaScript, prices in EC$ |
| **Gallery** `/gallery` | Six photographs in a grid with an accessible lightbox (keyboard, focus trap, Escape to close) |
| **Contact** `/contact` | Address, hours, a map link, and a contact form that stores the message in the database — with a plain POST fallback and an Ajax path that answers with JSON |
| **Book a table** `/book` | The one page open without signing in: pick a date and a party size, see only the seating times that can still take the party, and request the table. Submitting opens a confirmation card with the reserved date, time and party size, plus a six-digit booking code the host uses to find the table on arrival — and the same form posts normally, with a flash alert, when JavaScript is off |
| **Login / Register** | Sign in with your own account, or create one on the same page |
| **My bookings** `/my-bookings` | A signed-in member's own tables: every reservation held under the address they signed up with, split into **Coming up** and **Earlier visits**, each card carrying the code to show at the door |

Every page also carries a **light / dark mode switch** in the navigation. The site starts light, and
the switch repaints the whole site from a single dark palette; the choice is remembered in the
browser, so it survives a reload. Nothing about it needs a server round-trip.

Even a wrong turn keeps the site: a mistyped address (404), a diner opening a staff page (403), an
idle form (419), a rate limit (429) and a server fault (500/503) each render a branded page that
reuses the same shell and the remembered theme, and always offers a way home.

### Owner tools (admin only)

| Page | What it does |
| --- | --- |
| **Dashboard** `/admin` | Dish, message and reservation counts, the latest five messages, the dishes in each section, and the next reservations |
| **Inbox** `/admin/messages` | The contact form's messages, ten per page, unread flagged with a **New** badge, mark read/unread, delete behind a confirm dialog, reply by email |
| **Reservations** `/admin/bookings` | The reservation book: upcoming, past or all, each row carrying its six-digit booking code, confirm a table, cancel it (which frees its seats), or delete it |
| **Menu management** `/admin/menu` | Create, edit and delete dishes, set price, section, order, photograph and availability, with validation on every write |

Changes made in the dashboard appear on the public menu immediately, and a cancelled reservation
returns its seats to the times the public booking page offers.

### The service board (staff)

A colleague signs in with a work address and works a shift from one screen.

| Page | What it does |
| --- | --- |
| **Today** `/staff` | Parties, covers, the next arrival, pending requests and messages still waiting on a reply |
| **Reservations** `/staff/bookings` | The same book as the owner's, plus a six-digit **code lookup** so the host can find the table a guest shows at the door, and confirm or release a table |
| **The "86" board** `/staff/menu` | Flip a dish's availability the moment it runs out, without leaving the floor |
| **Inbox** `/staff/messages` | The contact messages, with **read** and **replied** flags so the team can share the job |

The board reads and writes the same tables as the dashboard, so a table confirmed here is held and a
dish switched off here leaves the public menu at once.

---

## Technology

| Layer | Choice | Version |
| --- | --- | --- |
| Framework | Laravel | 13.45.0 |
| Language | PHP | 8.5.12 |
| Database | MySQL 8.4 (Aiven, managed) / MariaDB (local) | 8.4 / 10.11.16 |
| Layout & components | Bootstrap | 5.3.3 (self-hosted) |
| Front end | Blade templates, hand-written CSS, vanilla JavaScript + jQuery | jQuery 3.7.1 |
| Web server | PHP built-in server (Render) / Apache (XAMPP, local) | 8.5 / 2.4.x |
| Tests | PHPUnit (SQLite in memory) | 11.x |
| Hosting | Render — free Docker web service, served over HTTPS | — |

Bootstrap 5.3.3 and jQuery 3.7.1 are served from the site's own `public/vendor` folder, not a public
CDN, so a network or extension that blocks the CDN cannot silently strip the JavaScript behind the
menus, the booking card and the alerts. Bootstrap supplies the responsive grid (`container`, `row`,
`col-*`), the flash-message alerts with their dismiss button, the paginator markup, and the handful of
utility classes the views use (`mb-3`, `d-flex`, `w-100`). It is not the design: `public/css/app.css`
is loaded **after** Bootstrap and owns the identity — palette, typography, hero, dish cards, gallery,
dashboard — overriding Bootstrap's defaults wherever the two meet. All four files are served with a
content hash in the URL (`app/Support/AssetUrl.php`), so a deploy that changes any of them is a new URL
and no browser can keep serving a cached copy.

---

## Project structure

```
app/
  Http/Controllers/
    AuthController.php          sign in, register, sign out
    HomeController.php          home page (featured dishes, open status)
    MenuController.php          the public menu, grouped by section
    ContactController.php       contact form: plain POST and Ajax/JSON
    PageController.php          about, gallery
    BookingController.php       public reservation page, availability, store
    Admin/
      DashboardController.php   stat tiles, the latest messages, next reservations
      MessageController.php     inbox, read/unread toggle, delete
      BookingController.php     reservation book, confirm/cancel, delete
      MenuItemController.php    menu CRUD with validation
    Staff/
      DashboardController.php   the day's covers, the next arrival, outstanding jobs
      BookingController.php     reservations, six-digit code lookup, confirm/release
      MenuController.php        the "86" board — flip a dish's availability
      MessageController.php     inbox with read and replied flags
  Http/Middleware/
    EnsureUserIsAdmin.php       'admin' guard → 403 for members
    EnsureUserIsStaff.php       'staff' guard → 403 for diners, admits the owner
  Models/                       User, Category, MenuItem, Message, Booking
  Services/
    BookingCalendar.php         the seating rules and live availability
  Support/
    AssetUrl.php                content-hashed URL for the site's own CSS and JS
  Providers/AppServiceProvider.php   unread-count view composer, paginator style

database/
  migrations/                   10 migrations, each documented in a comment block
  seeders/                      MenuSeeder (16 dishes), DemoUserSeeder, MessageSeeder
  factories/                    User, Category, MenuItem, Message, Booking

config/
  bookings.php                  timezone, slot length, capacity, party size, opening windows
  staff.php                     the restaurant's own email domain (STAFF_EMAIL_DOMAIN)

public/
  css/app.css                   2,238 lines, 27 numbered sections
  js/app.js                     861 lines, 14 features
  images/                       25 photographs (see credits below) plus the tab icon — the logo, cut to a circle
  vendor/                       pinned jQuery 3.7.1 and Bootstrap 5.3.3 (css + js)

resources/views/
  layouts/app.blade.php         shell: skip link, nav, flash messages, footer
  pages/                        home, about, menu, gallery, contact, book, my-bookings
  auth/                         login (sign in and create account on one page)
  admin/                        dashboard, partials/nav, messages/, bookings/, menu/
  staff/                        service board: dashboard, bookings/, menu/, messages/, partials/

routes/web.php                  39 routes: guest, reservations (public), the gated pages, the member's own bookings, the admin dashboard, the staff board
scripts/smoke-test.mjs          end-to-end HTTP test against any base URL
tests/Feature/                  8 suites, 68 tests, 303 assertions
```

---

## Running it locally

Requirements: PHP 8.2+, Composer, MySQL or MariaDB.

```bash
git clone https://github.com/deevonjoseph/nutmeg-spice-restaurant.git
cd nutmeg-spice-restaurant
composer install
cp .env.example .env
php artisan key:generate
```

Create the database and a user, then set the four `DB_` values in `.env`:

```sql
CREATE DATABASE nutmeg_spice CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'nutmeg'@'localhost' IDENTIFIED BY 'your-password';
GRANT ALL PRIVILEGES ON nutmeg_spice.* TO 'nutmeg'@'localhost';
```

```bash
php artisan migrate --seed
php artisan serve        # or point Apache at the public/ directory
```

`--seed` creates the 16-dish menu, the three demo accounts and three example messages.

### Tests

```bash
php artisan test                    # 68 feature tests, 303 assertions
node scripts/smoke-test.mjs         # end-to-end HTTP checks against a running server
BASE_URL=https://nutmeg-spice.onrender.com node scripts/smoke-test.mjs
```

The smoke test creates a message, a dish and a reservation, then removes them again and re-reads the
inbox and the reservation book to prove the demo data is exactly as it found it. It also signs in as
staff, checks that a diner is refused the service board, and looks a table up by its six-digit code.
It matches its own messages by their unique subject, not by email — a proxy in front of the site can
rewrite email addresses, and a search for them would silently find nothing.

---

## Deployment

The published copy runs on **Render** as a free Docker web service, with the database on **Aiven for
MySQL** (managed MySQL 8.4, TLS required). The repository's `Dockerfile` installs PHP 8.5 with the
extensions Laravel needs, the locked Composer dependencies, and a boot command that waits for MySQL,
migrates, seeds and then serves on the port Render assigns. `render.yaml` is a Render Blueprint: it
declares the web service and health-checks `/login`.

Render builds from GitHub, so a Blueprint can be created straight from the repository URL. From a
clean account the steps are:

1. Create a free **Aiven for MySQL** service and download its project CA certificate (`ca.pem`). Note
   the host, port, user, password and database name.
2. In Render, create a new Blueprint pointing at this repository's `render.yaml`.
3. Fill in the four `sync: false` values the Blueprint asks for (`APP_KEY`, `APP_URL`, `DB_HOST`,
   `DB_PASSWORD`) — these are intentionally kept out of the repository.
4. Deploy. Render builds the Dockerfile and serves the result over HTTPS.

Aiven requires TLS, so its **public project CA** is committed at `docker/certs/aiven-ca.pem` (it is a
public certificate, safe to publish) and PDO is pointed at it with `MYSQL_ATTR_SSL_CA`, which
`config/database.php` reads from the environment. The secrets stay out of the repo: `APP_KEY`,
`APP_URL`, `DB_HOST` and `DB_PASSWORD` are marked `sync: false` in `render.yaml` and entered in the
Render dashboard instead.

Set these variables on the `nutmeg-spice` service:

| Variable | Value | Why |
| --- | --- | --- |
| `APP_NAME` | `Nutmeg & Spice` | Shown in titles and the layout |
| `APP_ENV` / `APP_DEBUG` | `production` / `false` | Production behaviour, no stack traces to visitors |
| `APP_KEY` | `base64:…` | Encrypts sessions and signed cookies (`sync: false`) |
| `APP_URL` | `https://nutmeg-spice.onrender.com` | Absolute URLs in redirects, assets and forms (`sync: false`) |
| `LOG_CHANNEL` | `stderr` | Render collects logs from stdout/stderr |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | `database` | The migrations already create those tables |
| `TRUSTED_PROXIES` | `*` | Render terminates TLS; without it links are generated as `http://` |
| `DB_CONNECTION` | `mysql` | The brief requires MySQL, not sqlite |
| `DB_HOST` | the Aiven host (`…aivencloud.com`) | Aiven service hostname (`sync: false`) |
| `DB_PORT` | the Aiven port | Aiven listens on a non-default port |
| `DB_DATABASE` | `defaultdb` | Aiven's default database |
| `DB_USERNAME` | `avnadmin` | Aiven's default user |
| `DB_PASSWORD` | the Aiven password | Aiven service password (`sync: false`) |
| `MYSQL_ATTR_SSL_CA` | `/app/docker/certs/aiven-ca.pem` | Points PDO at Aiven's CA for the required TLS |

The image also runs locally, against any MySQL:

```bash
docker build -t nutmeg-spice .
docker run --rm -p 8080:8080 \
  -e APP_KEY="$(php artisan key:generate --show)" \
  -e DB_CONNECTION=mysql -e DB_HOST=host.docker.internal \
  -e DB_DATABASE=nutmeg_spice -e DB_USERNAME=nutmeg -e DB_PASSWORD=your-password \
  nutmeg-spice
```

On Render's free plan the service spins down after about fifteen idle minutes and wakes on the next
request, so the first visit after a quiet spell can take up to a minute to answer (the dashboard
shows the same warning); after that it responds normally.

---

## Security

- **Passwords** are hashed with bcrypt through Laravel's `Hash` facade; the plain password is never stored or logged.
- **Every query** goes through Eloquent or the query builder, so values are bound as parameters — no string-concatenated SQL.
- **Every form** carries a CSRF token; `PUT` and `DELETE` are sent with method spoofing (`_method`).
- **Every route that writes** validates its input: `Rule::exists('categories','id')` for the section, `Rule::in()` for the photograph, numeric bounds for price and position, length bounds for text.
- **Every behind-the-scenes route is guarded twice**: `auth` sends guests to the login page, then `admin` (the dashboard) or `staff` (the service board) returns **403** to anyone without the right role. All three are covered by tests.
- **The reservation page is the one public exception**, and it is documented as such: it reads only the open slots and writes a validated booking. Every field is checked, the party size is bounded, and the chosen slot is re-checked on submit inside a transaction with a row lock, so the last table cannot be sold twice.
- **Each throttled route names its own counter** (`throttle:10,1,login`, `throttle:5,1,register`, `throttle:10,1,contact`, `throttle:30,1,availability`, `throttle:10,1,booking`). Laravel keys an unnamed throttle on the visitor's address rather than the route, so without the name ordinary booking traffic could spend the sign-in allowance and lock a visitor out of the login form. Sign-in allows ten attempts a minute, which leaves room for a shared office address (and for the verification suite, which makes five) while staying far below what a password-guessing run needs.
- **The service board has its own gate**: a signed-in member who types `/staff` is refused with a 403 by the `staff` middleware, and only an address on the restaurant's own domain is granted the staff role in the first place.
- **Session id is regenerated** on sign-in, so a pre-login session cannot be fixed by an attacker.
- The menu photograph is chosen from a fixed list of files already in `public/images` — there is no upload path, so no user-supplied file can be written to the server.
- Deleting a menu section that still has dishes fails loudly (`restrictOnDelete`) instead of orphaning them.

---

## Photographs

All photographs are openly licensed and credited here as their licences require.

| File | Title | Photographer | Licence | Source |
| --- | --- | --- | --- | --- |
| `hero.jpg` | Seafood platter at Trennerys Hotel on the Wild Coast | South African Tourism | CC BY 2.0 | [Flickr](https://www.flickr.com/photos/25779097@N08/9261400916) |
| `gallery-01.jpg` | Pan-Seared Red Snapper | ralph and jenny | CC BY 2.0 | [Flickr](https://www.flickr.com/photos/92269745@N00/8162548747) |
| `gallery-02.jpg` | Fried plantains | Phil Denton | CC BY-SA 2.0 | [Flickr](https://www.flickr.com/photos/37475039@N04/6110590521) |
| `gallery-03.jpg` | Jamaican breakfast: ackee, saltfish and callaloo | Karolyn | CC BY 2.0 | [Wikimedia Commons](https://commons.wikimedia.org/w/index.php?curid=8837741) |
| `gallery-04.jpg` | Indian Spices | sara marlowe | CC BY 2.0 | [Flickr](https://www.flickr.com/photos/8237601@N06/8170948596) |
| `gallery-05.jpg` | Nutmeg and cocoa | tristanf | CC BY 2.0 | [Flickr](https://www.flickr.com/photos/89056504@N00/4629250024) |
| `gallery-06.jpg` | Restaurant interior | zoetnet | CC BY 2.0 | [Flickr](https://www.flickr.com/photos/13286453@N00/5176276604) |
| `about.jpg` | Betsy's Table | sebrenner | CC BY 2.0 | [Flickr](https://www.flickr.com/photos/55449327@N00/333292627) |
| `menu-callaloo.jpg` | Jamaican callaloo | Karolyn | CC BY 2.0 | [Wikimedia Commons](https://commons.wikimedia.org/w/index.php?curid=107004590) |
| `menu-roti.jpg` | Roti roll | kkalyan | CC BY-SA 2.0 | [Flickr](https://www.flickr.com/photos/35581095@N00/1600199245) |
| `menu-plantain.jpg` | Fried plantains | jeffreyw | CC BY 2.0 | [Flickr](https://www.flickr.com/photos/7927684@N03/4580820053) |
| `menu-icecream.jpg` | Vanilla ice cream with caramel | Nikolas Moya | CC BY 2.0 | [Flickr](https://www.flickr.com/photos/70997575@N03/9890290903) |
| `menu-pudding.jpg` | Sweet potato pudding | Glory Foods | CC BY 2.0 | [Flickr](https://www.flickr.com/photos/60211531@N08/6522322175) |
| `menu-breadfruit.jpg` | Breadfruit | Henrique Vicente | CC0 1.0 | [Flickr](https://www.flickr.com/photos/51314820@N00/70294983) |
| `logo-nutmeg.jpg` | Nutmeg fruit, seed and aril | Slashme | CC BY-SA 4.0 | [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Nutmeg_fruit_seed_and_aril.jpg) |
| `menu-oildown.jpg` | Breadfruit theeyal | Sanjoykanneth | CC BY-SA 4.0 | [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:BREADFRUIT_THEEYAL.JPG) |
| `menu-snapper.jpg` | Grilled snapper and sardines | Alpha | CC BY-SA 2.0 | [Flickr](https://www.flickr.com/photos/avlxyz/4091835039) |
| `menu-lambie.jpg` | Cayman conch fritters | Jack Kennard | CC BY 2.0 | [Flickr](https://www.flickr.com/photos/javajoba/3876175119) |
| `menu-oxtail.jpg` | Oxtail stew | Kent Wang | CC BY-SA 2.0 | [Flickr](https://www.flickr.com/photos/kentwang/196776046) |
| `menu-macaroni.jpg` | Macaroni pie | Wendy Harman | CC BY 2.0 | [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Macaroni_pie_1.jpg) |
| `menu-mauby.jpg` | Mauby bark with cinnamon and bay leaf | anaxmedia | CC BY-SA 2.0 | [Flickr](https://www.flickr.com/photos/aneil4lom/52910773709) |
| `menu-sorrel.jpg` | Roselle drink | Nsfcom | CC BY-SA 4.0 | [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Roselle_drink.JPG) |
| `menu-cocoa-tea.jpg` | Hot chocolate | Steve Buissinne | CC0 1.0 | [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Hot-chocolate-1058197.jpg) |
| `menu-coconut-water.jpg` | Young coconut drink | Shameelnurani313 | CC BY-SA 4.0 | [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Young_Coconut_Drink.jpg) |
| `menu-black-cake.jpg` | Trinidad and Tobago-style black cake | Guettarda | CC BY-SA 4.0 | [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Trinidad_and_Tobago-style_black_cake.jpg) |

Two dishes are shown as the thing they are made from rather than as a finished plate, because no
openly licensed photograph of the dish itself could be found: Oil Down uses a picture of breadfruit
cooked in coconut milk (its defining ingredient) and Mauby uses a picture of the bark and spices it
is brewed from. Showing the ingredients is honest; showing a different dish would not be.

The tab icon — `favicon-32.png`, `favicon.png` and `apple-touch-icon.png` — is `logo-nutmeg.jpg`
cut into a circle and rasterised to the sizes a browser tab and a phone home screen ask for, so the
one credit above covers it too. The two tab PNGs have a transparent background outside the circle;
the larger phone icon sits on the site's cream so a home screen never shows black corners.

---

## Author

Deevon Joseph — Web Design, 2026.

The full project report, including the database design, testing record and deployment notes, is in
[`REPORT.md`](REPORT.md).
