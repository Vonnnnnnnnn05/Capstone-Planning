# LibMuseTrack-Q Native PHP Prototype Plan

## Summary
Create a native PHP + MySQL prototype for **LibMuseTrack-Q**, based on the provided documentation. The prototype will focus on a working MVP suitable for presentation and early testing, using **Bootstrap CSS**, **Font Awesome icons**, and a **70/20/10 color ratio**.

The prototype will cover web and kiosk-style workflows for library and museum operations: registration, appointments, QR-based verification, borrowing/returns, fines, dashboards, and reports.

## Key Implementation Direction
- Use **native PHP 8**, **MySQL**, **HTML**, **CSS**, **JavaScript**, **Bootstrap**, and **Font Awesome**.
- Use a simple MVC-like folder structure:
  - `config/` for database connection and app settings
  - `includes/` for shared header, sidebar, footer, auth guards
  - `modules/` for each feature area
  - `assets/` for CSS, JS, images, and icons
- Use Bootstrap components for layout, tables, modals, forms, alerts, badges, cards, and responsive grids.
- Use Font Awesome icons for navigation and action buttons.
- Apply 70/20/10 color ratio:
  - **70% primary neutral/base:** light background, white content areas, dark readable text
  - **20% secondary brand color:** official-looking blue/teal for sidebar, headers, and main controls
  - **10% accent color:** gold/yellow or green for QR, success states, highlights, and important actions

## Core Prototype Modules
- **Authentication and Roles**
  - Admin
  - Library Staff
  - Museum Staff
  - Borrower/Member
  - Visitor/Kiosk user
- **Dashboard**
  - Total appointments
  - Registered visitors and members
  - Fines collection
  - Library and museum visits
  - Borrowed and returned books
- **Library Management**
  - Book records
  - Book inventory status
  - Borrower/member records
  - Borrow book transaction
  - Return book transaction
  - Overdue and fine tracking
- **Museum Management**
  - Artifact/exhibit records
  - Museum visit records
  - Appointment monitoring
- **Visitor and Appointment Module**
  - Visitor registration
  - Appointment request form
  - Appointment status tracking
  - Appointment slip with QR code placeholder
- **Electronic Logbook**
  - QR/manual check-in
  - QR/manual check-out
  - Visitor attendance history
  - Appointment verification screen
- **QR Features**
  - Member ID QR placeholder
  - Appointment QR placeholder
  - QR verification page for kiosk flow
  - For prototype, QR can be generated using stored unique codes or rendered as placeholder QR images until the scanner flow is finalized.
- **Email and Feedback**
  - Appointment confirmation screen
  - Email notification placeholder
  - Client satisfaction form
- **Reports**
  - List of books
  - List of museum artifacts
  - List of borrowers
  - Book inventory
  - Borrowed and returned books
  - Fines collection
  - Appointment list
  - Visitor logbook report
  - Member ID and appointment slip printable views

## Database Planning
Use MySQL tables for:
- `users`
- `roles`
- `members`
- `visitors`
- `books`
- `book_transactions`
- `fines`
- `artifacts`
- `appointments`
- `logbook_entries`
- `feedback`
- `notifications`

Each table should include basic audit fields such as `created_at`, `updated_at`, and status fields where needed.

## Main Screens
- Login page
- Admin dashboard
- Staff dashboard
- Kiosk home screen
- Visitor registration page
- Appointment form
- Appointment verification page
- Member profile page
- Book inventory page
- Borrow book page
- Return book page
- Fines page
- Artifact management page
- Electronic logbook page
- Reports page
- Printable member ID with QR
- Printable appointment slip with QR

## Prototype Priorities
1. Build shared layout, navigation, role-based dashboard, and database connection.
2. Build CRUD screens for books, artifacts, members, visitors, and appointments.
3. Build borrowing, returning, fines, and logbook flows.
4. Add QR placeholder/generation flow for members and appointments.
5. Add dashboard counters and report pages.
6. Add print views for member ID and appointment slip.
7. Polish UI using Bootstrap, Font Awesome, and the 70/20/10 color system.

## Test Plan
- Confirm each role can access only its intended pages.
- Confirm visitor and member registration saves correctly.
- Confirm appointment creation, approval, and verification flow.
- Confirm borrowing and return transactions update book availability.
- Confirm overdue/fine records display correctly.
- Confirm check-in/check-out records appear in the electronic logbook.
- Confirm dashboard counters match database records.
- Confirm report pages show correct filtered data.
- Confirm printable member ID and appointment slip display QR placeholders correctly.
- Confirm pages are responsive on desktop, tablet, and kiosk-sized displays.

## Assumptions
- The first prototype should be a **functional MVP**, not just static mockups.
- The app will be built for local XAMPP first.
- MySQL will be used as the database.
- Bootstrap and Font Awesome may be loaded locally or through CDN depending on internet availability.
- Email sending may start as a placeholder/logged notification in the prototype.
- QR scanning can start with manual code entry or generated QR placeholders, then be upgraded to real scanner support later.
