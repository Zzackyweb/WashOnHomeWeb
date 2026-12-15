# WashOnHome MVP

Concierge marketplace MVP for on demand car washing in Palembang, built with native PHP, MySQL, HTML, CSS, and JavaScript for XAMPP. Customer orders are submitted to the admin; the admin checks availability with the selected partner over WhatsApp and updates the order status manually.

## Requirements

- XAMPP with Apache, MySQL/MariaDB, and PHP 8.0 or newer
- PHP PDO MySQL and Fileinfo extensions enabled
- A browser

## Install locally

1. Copy this project into `C:\xampp\htdocs\Washonhomeweb2` (or another folder under `htdocs`).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin` and import `database.sql`. Import it once; it creates the `washonhome` database, tables, three labeled demo partners, and sample packages.
4. Check the database credentials in `config.php`. The defaults match a typical local XAMPP install (`root` with an empty password).
5. Open `http://localhost/Washonhomeweb2/setup-admin.php`. Create the first admin account with a password of at least 10 characters. This one-time page stops working after the first account exists. Remove `setup-admin.php` after account creation.
6. Visit `http://localhost/Washonhomeweb2/` to use the site. Admin sign-in is at `http://localhost/Washonhomeweb2/admin/login.php`.

`APP_URL` is set to `/Washonhomeweb2` for this XAMPP folder. If you rename the folder or install it directly in the web root, update `APP_URL` in `config.php` to match. Keep the trailing slash off.

## Main flows

- Browse and filter partners by name, area, service, and starting price.
- Open a partner profile, compare packages, and submit a booking request.
- The booking confirmation includes a generated order number. The booking starts in `pending` status.
- Apply as a partner. Applications are hidden from the marketplace until an admin approves them.
- The admin dashboard links to customer and partner WhatsApp chats and can update booking and application status.
- Admin statistics show page and funnel events, orders, repeat customer numbers, service interest, and a notes area for validation findings.

All three included partners are **DEMO** records with simulated prices and no real customer reviews or ratings. Replace or approve real partner records after validating their details and service areas. If an approved application has no submitted package prices, the MVP creates an explicitly provisional Rp 40.000 starting package so the profile can receive bookings; the admin must verify that price with the partner.

## MVP measurement notes

Page, partner list, partner detail, booking click, form submission, and partner application events are recorded in `analytics_events`. A visitor is estimated using a PHP browser session; this is not a unique-person count and may count the same person more than once across browsers or sessions. Booking completion means a request was submitted; the admin must update the order to **confirmed** or **completed** after manual coordination. Returning customers are estimated by repeated WhatsApp number, so shared or mistyped numbers affect that measure.

Use **Admin → Statistik & pembelajaran** to record interview feedback, complaints, partner issues, test results, and ideas. Combine behavior counts with 5–10 customer interviews, partner interviews, and observed booking usability sessions before deciding whether to persevere or pivot.

## Structure

```text
Washonhomeweb2/
├── admin/              # Login, booking/application dashboard, statistics
├── assets/             # Responsive styles and small interactions
├── includes/           # Shared header and footer
├── uploads/            # Partner photos, created on first photo upload
├── config.php          # Database settings and common helpers
├── database.sql        # Schema and labeled demo seed data
├── index.php           # Landing page
├── partners.php        # Searchable marketplace
├── partner.php         # Partner profile and packages
├── booking.php         # Booking form
├── join.php            # Partner application form
└── setup-admin.php     # One-time initial admin account setup
```

This MVP does not process payments, track vehicles, or automatically dispatch work. Customers pay directly under their agreement with the service provider.
