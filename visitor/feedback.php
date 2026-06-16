<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';

render_crud_page([
    'self' => 'visitor/feedback.php',
    'title' => 'Client Satisfaction Feedback',
    'active' => 'feedback',
    'phase' => 'Phase 6.2',
    'description' => 'Collect ratings for functionality, acceptability, and reliability.',
    'roles' => [ROLE_ADMIN, ROLE_MUSEUM, ROLE_LIBRARY, ROLE_MEMBER, ROLE_VISITOR],
    'table' => 'feedback',
    'fields' => [
        ['name' => 'respondent_name', 'label' => 'Respondent Name', 'required' => true],
        ['name' => 'service_type', 'label' => 'Service Type', 'type' => 'select', 'required' => true, 'options' => ['Library Visit' => 'Library Visit', 'Museum Visit' => 'Museum Visit', 'Borrowing' => 'Borrowing', 'Kiosk' => 'Kiosk']],
        ['name' => 'functionality_rating', 'label' => 'Functionality Rating', 'type' => 'number', 'required' => true],
        ['name' => 'acceptability_rating', 'label' => 'Acceptability Rating', 'type' => 'number', 'required' => true],
        ['name' => 'reliability_rating', 'label' => 'Reliability Rating', 'type' => 'number', 'required' => true],
        ['name' => 'comments', 'label' => 'Comments', 'type' => 'textarea', 'wide' => true],
    ],
]);
