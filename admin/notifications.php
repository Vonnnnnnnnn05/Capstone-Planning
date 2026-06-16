<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';

render_crud_page([
    'self' => 'admin/notifications.php',
    'title' => 'Notification Queue',
    'active' => 'notifications',
    'phase' => 'Phase 6.1',
    'description' => 'Logged notification placeholders for email reminders and updates.',
    'roles' => [ROLE_ADMIN],
    'table' => 'notifications',
    'fields' => [
        ['name' => 'recipient', 'label' => 'Recipient', 'required' => true],
        ['name' => 'subject', 'label' => 'Subject', 'required' => true],
        ['name' => 'channel', 'label' => 'Channel', 'type' => 'select', 'required' => true, 'options' => ['email-placeholder' => 'Email Placeholder', 'sms-placeholder' => 'SMS Placeholder', 'system' => 'System']],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['Queued' => 'Queued', 'Sent' => 'Sent', 'Failed' => 'Failed']],
        ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'wide' => true, 'required' => true],
    ],
]);
