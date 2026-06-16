# LibMuseTrack-Q Native PHP Development Planning

## Summary

Develop **LibMuseTrack-Q**, a web and kiosk-based Library and Museum Management System for Sultan Kudarat Provincial Library and Museum using **native PHP**, **MySQL**, **Tailwind CSS**, **external custom CSS when needed**, **modal components**, and **Font Awesome icons**. The system will support visitor registration, member management, appointments, QR/code-based verification, book borrowing and returns, fines, dashboards, feedback, and reports.

## Key Stack And Structure

* Use native PHP with a simple modular structure:

  * `config/`
  * `includes/`
  * `session/`
  * `assets/`
  * `admin/`
  * `library/`
  * `museum/`
  * `visitor/`
  * `kiosk/`
  * `reports/`

* Use MySQL tables for:

  * users
  * roles
  * members
  * visitors
  * books
  * artifacts
  * appointments
  * logbook entries
  * borrowing transactions
  * fines
  * feedback
  * notifications

* Use **Tailwind CSS** for:

  * responsive layouts
  * dashboard cards
  * sidebar navigation
  * forms
  * buttons
  * tables
  * badges
  * alerts
  * modal designs
  * kiosk-friendly screens
  * print-friendly layouts

* Use **Font Awesome** for:

  * sidebar icons
  * dashboard card icons
  * action buttons
  * status indicators
  * report actions
  * QR/code actions

* Use `assets/css/style.css` only for:

  * custom 70/20/10 color system
  * reusable design polish
  * print styles
  * kiosk screen adjustments
  * custom animations or overrides

## Development Phases

### Phase 1.1: Project Setup And Base Layout

Set up the native PHP project structure, database connection, reusable header, sidebar, footer, session helpers, and login/logout flow.

### Phase 1.2: Roles And Access Control

Create role-based access for Admin, Library Staff, Museum Staff, Borrower/Member, and Visitor/Kiosk users. Restrict pages based on role.

### Phase 1.3: Tailwind UI Foundation

Create the main Tailwind layout, dashboard shell, responsive sidebar navigation with Font Awesome icons, reusable modal templates, form styles, table styles, alert messages, badges, and kiosk-friendly screens.

### Phase 2.1: Library And Museum Information Management

Build CRUD modules for books, book inventory, museum artifacts, exhibits, and basic library/museum information using Tailwind-styled tables, forms, and modals.

### Phase 2.2: Visitor Registration

Build visitor registration for web and kiosk use, including personal information, visit purpose, and visitor record storage.

### Phase 2.3: Borrower And Member Management

Build member registration, member profiles, borrower records, QR/member code assignment, and printable member ID layout.

### Phase 2.4: Fines Management

Build fine records, overdue tracking, fine status, payment status, and fines collection monitoring.

### Phase 3.1: Book Borrowing Workflow

Allow registered members to request or borrow available books. Staff can approve transactions, assign due dates, and update book availability.

### Phase 3.2: Book Return Workflow

Allow staff to process returned books, update transaction status, restore book availability, and compute overdue fines when needed.

### Phase 3.3: Borrowing Transaction Modals

Use Tailwind-styled modal components for borrow approval, return confirmation, fine details, transaction viewing, and delete/archive confirmations.

### Phase 4.1: Appointment Scheduling

Build appointment forms for library and museum visits where visitors can choose schedule, purpose, and service type.

### Phase 4.2: Appointment Approval And Monitoring

Allow staff/admin to approve, reject, update, and monitor scheduled appointments, including daily visitor capacity.

### Phase 4.3: Appointment Slip With QR/Code

Generate an appointment slip containing appointment details and a QR/code placeholder for verification.

### Phase 5.1: Electronic Logbook

Build a logbook module for visitor check-in and check-out, with manual code entry as the first working QR verification method.

### Phase 5.2: Appointment Verification

Create kiosk/staff verification screens that validate member IDs or appointment codes before check-in.

### Phase 5.3: Visit History

Record visit date, time in, time out, visitor/member identity, purpose, and verification method.

### Phase 6.1: Email Notification Placeholder

Create notification records for appointment confirmation, reminders, borrowing updates, overdue notices, and feedback links. Email may begin as a placeholder or logged notification for MVP.

### Phase 6.2: Client Satisfaction Feedback

Create feedback forms using rating fields and comments. Store responses for evaluation of functionality, acceptability, and reliability.

### Phase 7.1: Admin Dashboard

Display Tailwind dashboard cards and chart sections for total appointments, registered visitors, members, fines collection, library visits, museum visits, borrowed books, and returned books.

### Phase 7.2: Staff Dashboards

Create role-specific dashboards for library staff and museum staff showing only relevant records and actions.

### Phase 8.1: Reports Module

Generate tabular reports for books, museum artifacts, borrowers, book inventory, borrowed/returned books, fines collection, appointment lists, and visitor logbook records.

### Phase 8.2: Printable Outputs

Create printable member ID with QR/code, appointment slip with QR/code, borrowing slip, return slip, and fines report.

### Phase 9.1: System Testing

Test login, role restrictions, CRUD operations, registration, appointment creation, approval, QR/code verification, borrowing, returning, fines, logbook, reports, and dashboards.

### Phase 9.2: User Evaluation

Prepare the system for evaluation by administrators, library staff, museum staff, borrowers/members, and visitors using functionality, acceptability, and reliability criteria.

### Phase 9.3: Final Polish

Improve responsive layouts, modal consistency, Font Awesome icon usage, table filters, form validation, empty states, print layouts, kiosk screens, and dashboard readability.

## Public Interfaces And Data Flow

* Login routes authenticate users and redirect by role.
* Admin manages users, roles, reports, dashboard, and all records.
* Library staff manages books, borrowers, borrowing/returning, fines, and library reports.
* Museum staff manages artifacts, appointments, visitor verification, logbook, and museum reports.
* Visitors/members register, schedule appointments, receive appointment/member codes, check in/out, and submit feedback.
* Kiosk screens support registration, appointment verification, and manual QR/code entry.

## Test Plan

* Verify each role can access only allowed modules.
* Verify visitor, borrower, book, artifact, and appointment records save correctly.
* Verify borrow and return transactions update book availability.
* Verify overdue records generate correct fines.
* Verify appointment approval creates a valid appointment slip/code.
* Verify check-in and check-out records appear in the electronic logbook.
* Verify dashboard totals match database records.
* Verify all report pages display correct filtered data.
* Verify Tailwind modals work for create, edit, view, confirm, and delete/archive actions.
* Verify print pages are clean and readable.
* Verify layout works on desktop, tablet, and kiosk-style screens.

## Assumptions

* The first build is a functional local XAMPP MVP.
* MySQL is the database.
* Tailwind CSS will be used as the main UI framework.
* QR scanning can start with generated/manual unique codes, then be upgraded to real scanner support.
* Email can start as a logged notification or placeholder if SMTP is not yet configured.
* Font Awesome may be loaded by CDN or local assets depending on availability.
* Tailwind may be loaded through CDN for faster MVP development or compiled locally for final deployment.
