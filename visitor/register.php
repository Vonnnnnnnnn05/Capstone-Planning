<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';

render_crud_page([
    'self' => 'visitor/register.php',
    'title' => 'Visitor Registration',
    'active' => 'visitor-register',
    'phase' => 'Phase 2.2',
    'description' => 'Web and kiosk visitor registration records.',
    'roles' => [ROLE_ADMIN, ROLE_MUSEUM, ROLE_LIBRARY, ROLE_MEMBER, ROLE_VISITOR],
    'table' => 'visitors',
    'fields' => [
        ['name' => 'visitor_code', 'label' => 'Visitor Code'],
        ['name' => 'full_name', 'label' => 'Full Name', 'required' => true],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
        ['name' => 'phone', 'label' => 'Phone'],
        ['name' => 'visitor_type', 'label' => 'Visitor Type', 'type' => 'select', 'required' => true, 'options' => ['Walk-in' => 'Walk-in', 'Researcher' => 'Researcher', 'Student' => 'Student', 'Guest' => 'Guest']],
        ['name' => 'purpose', 'label' => 'Purpose', 'required' => true],
    ],
    'before_save' => static function (array $data): array {
        if (empty($data['visitor_code'])) {
            $data['visitor_code'] = 'LMQ-VIS-' . strtoupper(bin2hex(random_bytes(3)));
        }

        return $data;
    },
]);
