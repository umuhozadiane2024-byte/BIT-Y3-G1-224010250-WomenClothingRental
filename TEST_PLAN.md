# Test Plan

| ID | Area | Test case | Steps | Expected result | Type |
|---|---|---|---|---|---|
| TC01 | Registration | Valid registration | Submit unique username, valid email, 8+ character password | Account is created; success message appears | Happy |
| TC02 | Registration | Duplicate email | Register again with an existing email | Duplicate error shown; no account created | Failure |
| TC03 | Registration | Weak password | Submit password under 8 characters | Validation stops submission | Failure |
| TC04 | Login | Valid credentials | Login with seed account | Session starts; redirects home | Happy |
| TC05 | Login | Wrong password | Enter valid email and wrong password | Login error shown | Failure |
| TC06 | Outfits | Create outfit | Admin submits valid name, size, color, price | Outfit appears in list | Happy |
| TC07 | Outfits | Negative price | Admin submits price -1 | Server validates and rejects | Failure |
| TC08 | Rentals | Create rental | User selects available outfit and valid dates | Rental and calculated total are created | Happy |
| TC09 | Rentals | End before start | Submit end date earlier than start date | Validation error; no rental created | Failure |
| TC10 | Payments | Record valid payment | Submit valid rental, amount, and method | Payment appears in list | Happy |
| TC11 | Payments | Negative amount | Submit -10 | Payment is rejected | Failure |
| TC12 | API search | Live search | Type “blue” in search box | Matching outfits update without reload | Happy |
| TC13 | Authorization | Customer opens admin route | Customer visits outfit-create | Access denied | Failure |
| TC14 | CSRF | Missing token | POST delete without CSRF token | Request ignored; record retained | Failure |
| TC15 | Security | Stored XSS attempt | Enter `<script>` in outfit name | Text is escaped and script not executed | Failure |
| TC16 | Responsive UI | Mobile layout | Open at 375px width | Navigation and tables remain usable | Happy |
| TC17 | Rental access | View another user's rental | Customer visits another rental edit URL | Redirects; rental not changed | Failure |
| TC18 | Outfit photos | View outfit catalog and search results | Open Home; search for an outfit | Correct outfit image is visible before and after live search | Happy |
| TC19 | Stock status | Browse inventory | Open Home and compare in-stock/rented labels with rental records | Counts distinguish available outfits from rented outfits, while both remain visible | Happy |
| TC20 | Customer permissions | Log in as customer | Open Home catalog and rentals | Customer sees no Add Outfit or Delete controls | Failure |
| TC21 | Admin permissions | Log in as admin | Open Home catalog | Admin sees Add Outfit and outfit management controls | Happy |
| TC22 | Currency display | View catalog and record payment | Open the Home catalog; enter a USD payment amount | Equivalent RWF and USD amounts are shown using the configured rate | Happy |
| TC23 | User dashboard | Log in as customer | Open Dashboard from navigation | Customer sees their own rental, payment, and active request summaries | Happy |
| TC24 | Admin dashboard | Log in as admin | Open Dashboard from navigation | Admin sees inventory, pending requests, payments, and recent rentals | Happy |
| TC25 | Dashboard access | Open dashboard while logged out | Visit `index.php?route=dashboard` | User is redirected to login | Failure |
| TC26 | Role themes | Log in as admin, then customer | Compare non-dashboard page backgrounds and surfaces | Admin pages and Home use violet/purple; customer pages use sky blue/white | Happy |
| TC27 | Dashboard theme | Log in as admin, then customer | Open Dashboard for each role | Both dashboards use sky blue and white | Happy |
| TC28 | Catalog consolidation | Visit `index.php?route=outfits` | Follow the redirect | Home opens at the outfit catalog section | Happy |
| TC29 | Login | Login with an unregistered email | Submit a valid email address that has no account | A notice asks the visitor to create an account and links to registration | Failure |
| TC30 | Rental details | View rentals as a customer or admin | Open the Rentals page | Rows show outfit size/color, customer details, dates, daily rate, total, and status | Happy |
| TC31 | Payment details | Log in as admin and open Payments | Review each rental and its payment entries | Rows show customer, outfit, dates, transaction amounts, remaining balance, method, and combined Paid/Unpaid rental status | Happy |
| TC32 | Home theme | Visit Home as a guest, customer, or admin | Open `index.php?route=home` | Home uses the violet and purple theme | Happy |
| TC33 | Home catalog | Visit Home as a guest, customer, or admin | Open `index.php?route=home`; browse or search the collection | Outfit cards, availability counts, and role-appropriate actions appear below the hero | Happy |
| TC34 | Email authentication choice | Open Login and Register | Select Continue with email and submit valid customer details | Email forms expand, validate, and complete the existing sign-in or registration flow | Happy |
| TC35 | Google authentication | Configure a Google OAuth web client and sign in as a customer | Register a new Google account, then sign in again with that account | A verified Google email creates one customer account; repeat sign-in reuses it; admin accounts cannot authenticate through Google | Happy |
| TC36 | Google OAuth state | Configure Google sign-in and alter or omit the callback state | Complete or simulate a callback with an invalid state | Sign-in is rejected and the user is returned to Login | Failure |
| TC37 | Username login | Sign in with a seeded username and password | Submit the customer username and password without selecting an account type | The customer is authenticated and sent to Home | Happy |
| TC38 | Payment filters | Open Payments as admin | Search a customer/outfit and switch between Paid and Unpaid filters | Matching rows and result count update without a page reload; empty results are explained | Happy |
| TC39 | Payment summary | Open Payments as admin | Compare collected, outstanding, transaction, and paid-rental summaries with underlying records | Summary values reflect all recorded payments and rental balances | Happy |
| TC40 | Contact page | Click Contact us in the navigation or footer; use View contact options for the full page | Verify the direct WhatsApp link and activate both contact methods on the page | Contact us opens a WhatsApp chat; the page also provides email and WhatsApp links to the listed details | Happy |
| TC41 | Page navigation | Click internal navigation links as a guest, customer, and admin; then use browser Back and Forward | Move between Home, Dashboard, Rentals, and other permitted pages | Page content and navigation update without a full-page reload; browser history and role-specific navigation remain correct | Happy |
| TC42 | Google authentication setup | Open Login without Google OAuth credentials configured and click Continue with Google | Follow the sign-in link | The link is clickable and returns a clear setup message instead of appearing disabled | Failure |
