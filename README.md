# Nutmeg & Spice — restaurant website

A full-stack restaurant website for a fictional Grenadian kitchen on the Carenage in St. George's.
Built with Laravel 13 and MySQL for the Web Design final project (2026).

**Live site:** https://conventions-modelling-kijiji-blend.trycloudflare.com

| Demo account | Email | Password |
| --- | --- | --- |
| Owner (admin) | `admin@nutmegspice.test` | `123` |
| Guest diner (member) | `member@nutmegspice.test` | `123` |

The site is behind a login gate, as the brief requires: every public page redirects to `/login`
until you sign in, and only an `admin` account sees the dashboard.

---

## What the site does

### Public pages (signed in)

| Page | What is on it |
| --- | --- |
| **Home** `/` | Hero, the kitchen's story in three facts, today's opening hours computed live in `America/Grenada`, three featured dishes read from the database, and a call to action |
| **About** `/about` | The restaurant's story, its values, and the people behind the pass |
| **Menu** `/menu` | All four sections (Mains, Sides, Drinks, Desserts) read from the database, filtered by section with JavaScript, prices in EC$ |
| **Gallery** `/gallery` | Six photographs in a grid with an accessible lightbox (keyboard, focus trap, Escape to close) |
| **Contact** `/contact` | Address, hours, a map link, and a contact form that stores the message in the database — with a plain POST fallback and an Ajax path that answers with JSON |
| **Login / Register** | Sign in, or create a member account |

### Owner tools (admin only)

| Page | What it does |
| --- | --- |
| **Dashboard** `/admin` | Dish count, visible dishes, unread messages, section count; the latest five messages; how many dishes are in each section |
| **Inbox** `/admin/messages` | The contact form's messages, ten per page, unread flagged with a **New** badge, mark read/unread, delete behind a confirm dialog, reply by email |
| **Menu management** `/admin/menu` | Create, edit and delete dishes, set price, section, order, photograph and availability, with validation on every write |

Changes made in the dashboard appear on the public menu immediately.

---

## Technology

| Layer | Choice | Version |
| --- | --- | --- |
| Framework | Laravel | 13.45.0 |
| Language | PHP | 8.5.12 |
| Database | MariaDB (MySQL compatible) | 10.11.16 |
| Layout & components | Bootstrap | 5.3.3 (CDN) |
| Front end | Blade templates, hand-written CSS, vanilla JavaScript + jQuery | jQuery 3.7.1 |
| Web server | Apache (XAMPP) | 2.4.x |
| Tests | PHPUnit (SQLite in memory) | 11.x |
| Hosting | HTTPS reverse tunnel to the local Apache server | — |

Bootstrap 5.3.3 is loaded from jsDelivr. It supplies the responsive grid (`container`, `row`,
`col-*`), the flash-message alerts with their dismiss button, the paginator markup, and the handful of
utility classes the views use (`mb-3`, `d-flex`, `w-100`). It is not the design: `public/css/app.css`
is loaded **after** Bootstrap and owns the identity — palette, typography, hero, dish cards, gallery,
dashboard — overriding Bootstrap's defaults wherever the two meet.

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
    Admin/
      DashboardController.php   stat tiles and the latest messages
      MessageController.php     inbox, read/unread toggle, delete
      MenuItemController.php    menu CRUD with validation
  Http/Middleware/
    EnsureUserIsAdmin.php       'admin' guard → 403 for members
  Models/                       User, Category, MenuItem, Message
  Providers/AppServiceProvider.php   unread-count view composer, paginator style

database/
  migrations/                   7 tables, each documented in a comment block
  seeders/                      MenuSeeder (16 dishes), DemoUserSeeder, MessageSeeder
  factories/                    User, Category, MenuItem, Message

public/
  css/app.css                   1,434 lines, 21 numbered sections
  js/app.js                     502 lines, 11 features
  images/                       25 photographs (see credits below)

resources/views/
  layouts/app.blade.php         shell: skip link, nav, flash messages, footer
  pages/                        home, about, menu, gallery, contact
  auth/                         login, register
  admin/                        dashboard, partials/nav, messages/, menu/

routes/web.php                  21 routes in three groups: guest, auth, admin
scripts/smoke-test.mjs          end-to-end HTTP test against any base URL
tests/Feature/                  20 tests, 80 assertions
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

`--seed` creates the 16-dish menu, the two demo accounts and three example messages.

### Tests

```bash
php artisan test                    # 20 feature tests, 80 assertions
node scripts/smoke-test.mjs         # end-to-end HTTP checks against a running server
BASE_URL=https://conventions-modelling-kijiji-blend.trycloudflare.com node scripts/smoke-test.mjs
```

The smoke test creates a message and a dish, then removes them again and re-reads the inbox to prove
the demo data is exactly as it found it. It matches its own messages by their unique subject, not by
email — a tunnel in front of the site rewrites email addresses, and a search for them would silently
find nothing.

---

## Security

- **Passwords** are hashed with bcrypt through Laravel's `Hash` facade; the plain password is never stored or logged.
- **Every query** goes through Eloquent or the query builder, so values are bound as parameters — no string-concatenated SQL.
- **Every form** carries a CSRF token; `PUT` and `DELETE` are sent with method spoofing (`_method`).
- **Every route that writes** validates its input: `Rule::exists('categories','id')` for the section, `Rule::in()` for the photograph, numeric bounds for price and position, length bounds for text.
- **Two locks on the dashboard**: `auth` sends guests to the login page, `admin` returns 403 to signed-in members. Both are covered by tests.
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

---

## Author

DeEvon Joseph — Web Design, 2026.

The full project report, including the database design, testing record and deployment notes, is in
[`REPORT.md`](REPORT.md).
