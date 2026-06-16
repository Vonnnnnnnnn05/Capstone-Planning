<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';

render_crud_page([
    'self' => 'library/members.php',
    'title' => 'Members',
    'active' => 'members',
    'phase' => 'Phase 2.3',
    'description' => 'Borrower/member registration with QR-ready member codes.',
    'roles' => [ROLE_ADMIN, ROLE_LIBRARY],
    'table' => 'members',
    'fields' => [
        ['name' => 'member_code', 'label' => 'Member Code'],
        ['name' => 'full_name', 'label' => 'Full Name', 'required' => true],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
        ['name' => 'phone', 'label' => 'Phone'],
        ['name' => 'membership_type', 'label' => 'Membership Type', 'type' => 'select', 'required' => true, 'options' => ['Borrower' => 'Borrower', 'Researcher' => 'Researcher', 'Student' => 'Student', 'Guest' => 'Guest']],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['Active' => 'Active', 'Suspended' => 'Suspended', 'Expired' => 'Expired']],
        ['name' => 'address', 'label' => 'Address', 'type' => 'textarea', 'wide' => true],
    ],
    'before_save' => static function (array $data): array {
        if (empty($data['member_code'])) {
            $data['member_code'] = 'LMQ-MEM-' . strtoupper(bin2hex(random_bytes(3)));
        }

        return $data;
    },
]);
