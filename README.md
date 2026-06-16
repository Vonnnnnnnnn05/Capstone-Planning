# LibMuseTrack-Q Prototype

Native PHP and MySQL prototype for Sultan Kudarat Provincial Library and Museum workflows.

## Stack
- PHP 8+
- MySQL / MariaDB
- PDO
- Composer
- PHPMailer
- Endroid QR Code
- Tailwind CSS CDN
- Font Awesome
- Custom CSS and JavaScript

## Structure
- `config/` shared bootstrap and config
- `session/` login, logout, and guard helpers
- `includes/` shared layout partials
- `assets/sql/schema.sql` database schema and seed users
- `assets/` CSS and JavaScript
- `admin/`, `library/`, `museum/`, `visitor/`, `kiosk/`, `reports/` role and module pages

## Setup
1. Start Apache and MySQL in XAMPP.
2. Run `composer install` if `vendor/` is missing.
3. Import `assets/sql/schema.sql` in phpMyAdmin.
4. Open `index.php`, then login through `session/login.php`.

## Optional SMTP Settings
Copy `.env.example` to `.env`, then put your Gmail app password in `SMTP_PASSWORD`. Without SMTP values, notifications are logged in the database.

- `SMTP_HOST`
- `SMTP_PORT`
- `SMTP_USERNAME`
- `SMTP_PASSWORD`
- `SMTP_SECURE`
- `MAIL_FROM_ADDRESS`
- `MAIL_FROM_NAME`
- `FINE_DAILY_RATE`

## Seed Accounts
All seed accounts use the password `password`.

- `admin@libmusetrack.local`
- `library@libmusetrack.local`
- `museum@libmusetrack.local`
- `kiosk@libmusetrack.local`

## Implemented Phases
- Phase 1: project structure, PDO config, reusable layout, auth, sessions, roles, Tailwind shell.
- Phase 2: books, artifacts, visitors, members, and fines CRUD.
- Phase 3: borrowing/return transaction records and modals.
- Phase 4: appointment scheduling and approval status records.
- Phase 5: kiosk manual code verification and electronic logbook.
- Phase 6: notification placeholders and client satisfaction feedback.
- Phase 7: admin, library, museum, and visitor dashboards.
- Phase 8: tabular reports and printable member/appointment outputs.

## Advanced Features
- Real QR code generation for member IDs and appointment slips through Composer.
- SMTP-ready appointment email notifications through PHPMailer.
- Automatic borrowing inventory updates.
- Automatic overdue status updates and fine creation.
- Auto-generated visitor, member, appointment, and borrowing codes.

