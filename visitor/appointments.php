<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/advanced.php';

render_crud_page([
    'self' => 'visitor/appointments.php',
    'title' => 'Appointments',
    'active' => 'appointments',
    'phase' => 'Phase 4.1 - 4.3',
    'description' => 'Schedule, approve, reject, monitor, and print QR-ready appointment slips.',
    'roles' => [ROLE_ADMIN, ROLE_MUSEUM, ROLE_LIBRARY, ROLE_MEMBER, ROLE_VISITOR],
    'table' => 'appointments',
    'fields' => [
        ['name' => 'appointment_code', 'label' => 'Appointment Code'],
        ['name' => 'full_name', 'label' => 'Full Name', 'required' => true],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
        ['name' => 'service_type', 'label' => 'Service Type', 'type' => 'select', 'required' => true, 'options' => ['Library Visit' => 'Library Visit', 'Museum Visit' => 'Museum Visit', 'Research Appointment' => 'Research Appointment', 'Borrower Transaction' => 'Borrower Transaction']],
        ['name' => 'visit_date', 'label' => 'Visit Date', 'type' => 'date', 'required' => true],
        ['name' => 'visit_time', 'label' => 'Visit Time', 'type' => 'time'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['Pending' => 'Pending', 'Approved' => 'Approved', 'Rejected' => 'Rejected', 'Completed' => 'Completed']],
        ['name' => 'purpose', 'label' => 'Purpose', 'type' => 'textarea', 'wide' => true],
    ],
    'before_save' => static function (array $data): array {
        if (empty($data['appointment_code'])) {
            $data['appointment_code'] = 'LMQ-APT-' . strtoupper(bin2hex(random_bytes(3)));
        }

        return $data;
    },
    'after_save' => static function (array $data): void {
        notify_appointment($data);
    },
]);
