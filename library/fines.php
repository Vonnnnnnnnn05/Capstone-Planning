<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';

render_crud_page([
    'self' => 'library/fines.php',
    'title' => 'Fines',
    'active' => 'fines',
    'phase' => 'Phase 2.4',
    'description' => 'Overdue and damage fine records with payment monitoring.',
    'roles' => [ROLE_ADMIN, ROLE_LIBRARY],
    'table' => 'fines',
    'fields' => [
        ['name' => 'transaction_code', 'label' => 'Transaction Code', 'required' => true],
        ['name' => 'member_code', 'label' => 'Member Code', 'required' => true],
        ['name' => 'amount', 'label' => 'Amount', 'type' => 'number', 'required' => true],
        ['name' => 'reason', 'label' => 'Reason', 'required' => true],
        ['name' => 'payment_status', 'label' => 'Payment Status', 'type' => 'select', 'required' => true, 'options' => ['Unpaid' => 'Unpaid', 'Paid' => 'Paid', 'Waived' => 'Waived']],
        ['name' => 'paid_at', 'label' => 'Paid Date', 'type' => 'date'],
    ],
]);
