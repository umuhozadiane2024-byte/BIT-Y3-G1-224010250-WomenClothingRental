# Online Women's Clothing Rental

Student: UMUHOZA DIANE  
Registration number: 224010250

## Features

- Customer registration and sign-in with email or username, plus optional Google OAuth
- Passwords use `password_hash()` and `password_verify()`; the account role is detected automatically at sign-in
- Admin/customer session roles
- Public home page and role-aware customer/admin dashboards
- Internal page navigation updates content without a full-page reload; browser back/forward navigation is supported
- Public Contact page with direct email and WhatsApp links; the main Contact us link opens it without a full-page reload
- Role-based styling: deep violet and purple for admin pages and the Home page, sky blue and white for customer pages and dashboards
- Home page includes the outfit catalog, live search, and inventory counts; the old `outfits` route redirects to that catalog
- Full CRUD for outfits and rentals
- Local outfit photos displayed in the catalog and live search
- Live counts for outfits in stock and currently rented
- Prices displayed in Rwandan francs and US dollars
- Payment dashboard with collection/balance summaries, payment-status badges, search, and status filters
- Create, read, update, and delete payments
- Create/read/update/delete users through admin management
- Live outfit search using a JSON Fetch API
- CSRF tokens, server-side validation, prepared statements, and HTML escaping
- Responsive vanilla HTML5, CSS3, and JavaScript

## Requirements

- XAMPP with Apache and MySQL
- PHP 8.0 or newer
- PHP cURL extension enabled for Google sign-in

## Setup

1. Copy this folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. For a new, empty database only, import `schema.sql`, then `seed.sql`. Do not re-import `schema.sql` into an existing database; it drops and recreates the application tables.
5. Update `config/database.php` if MySQL credentials differ:
   - database: `clothing_rental`
   - username: `root`
   - password: empty for default XAMPP
6. Open `http://localhost/Online-Women-Clothing-Rental-Project/public/`.

### Enable Google sign-in

Google sign-in is optional; email registration and login work without it.

1. In Google Cloud Console, create an OAuth client ID for a **Web application**.
2. Add this authorized redirect URI:
   `http://localhost/Online-Women-Clothing-Rental-Project/public/index.php?route=google-callback`
3. Copy `config/google.local.example.php` to `config/google.local.php`.
4. Put the client ID and client secret in `google.local.php`. Keep this local file private; it is excluded from Git.
5. Confirm the PHP cURL extension is enabled in XAMPP, then reload the login or registration page.

Google sign-in creates customer accounts only. Admins must continue to use email and password. Google OAuth credentials are not included in the submission.

## Seed accounts

| Role     | Email                        | Password    |
| -------- | ---------------------------- | ----------- |
| Admin    | `umuhozadiane2024@gmail.com` | `diane@123` |
| Customer | `diane@gmail.com`            | `diane@456` |

## Routes

| Route                                              | Purpose                                |
| -------------------------------------------------- | -------------------------------------- |
| `home`                                             | Public landing page and outfit catalog |
| `dashboard`                                        | Signed-in customer or admin dashboard  |
| `contact`                                          | Contact details and direct contact links |
| `register`, `login`, `logout`                      | Authentication                         |
| `google-auth`, `google-callback`                    | Optional Google customer sign-in       |
| `outfit-create`, `outfit-edit`, `outfit-delete`    | Outfit CRUD (admin create/edit/delete) |
| `rentals`                                          | Rental list                            |
| `rental-create`, `rental-edit`, `rental-delete`    | Rental CRUD                            |
| `payments`                                         | Payment list                           |
| `payment-create`, `payment-edit`, `payment-delete` | Payment management                     |
| `users`                                            | User management (admin)                |
| `user-create`, `user-edit`, `user-delete`          | User management (admin)                |
| `api/outfits?q=`                                   | JSON live outfit search                |

The former `outfits` route redirects to the catalog section on Home.

The seed catalog includes 12 outfit styles, with sample records marked as rented to demonstrate stock status. Outfit photos are stored in `public/assets/images/`. Admins can assign a local image path or an HTTP(S) image URL when creating or editing an outfit. The bundled sample photos are from [Unsplash](https://unsplash.com/license).

Prices are stored and calculated in USD. The interface shows the approximate RWF equivalent using **US$1 = RWF 1,478.983349**, rounded to the nearest franc. This rate was retrieved from [ExchangeRate-API](https://www.exchangerate-api.com) on 2026-11-23 and can be updated in `config/currency.php`.

## MVC structure

- `public/index.php` - front controller and route dispatch
- `app/controllers/` - request handling and role checks
- `app/views/` - server-rendered HTML templates
- `app/helpers.php` - escaping, CSRF, session, flash, and authorization helpers
- `config/database.php` - PDO database configuration
- `public/assets/` - vanilla CSS and JavaScript

## GitHub submission

Create a repository named:

`BIT-Y3-G1-224010250-OnlineClothingRental`

Add GitHub user `bemmy2005` as a collaborator. Do not include database credentials or secrets. All source code in this folder is original work written for this assignment.

## Test evidence

Run the application in Chrome and capture:

1. Registration, login, logout
2. Admin outfit create/edit/delete
3. Customer rental create and edit
4. Payment create/update/delete
5. Live search without page reload
6. Mobile responsive layout
7. Invalid form submission rejection
8. Unauthorized admin route rejection
9. CSRF POST rejection
10. SQL injection attempt treated as plain search input

For submission, place screenshots or a short demo recording in a `demo/` folder.
