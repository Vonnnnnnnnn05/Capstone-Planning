<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';

render_crud_page([
    'self' => 'museum/artifacts.php',
    'title' => 'Artifacts',
    'active' => 'artifacts',
    'phase' => 'Phase 2.1',
    'description' => 'Museum artifact and exhibit information records.',
    'roles' => [ROLE_ADMIN, ROLE_MUSEUM],
    'table' => 'artifacts',
    'fields' => [
        ['name' => 'artifact_code', 'label' => 'Artifact Code', 'required' => true],
        ['name' => 'name', 'label' => 'Name', 'required' => true],
        ['name' => 'collection', 'label' => 'Collection'],
        ['name' => 'period_label', 'label' => 'Period'],
        ['name' => 'condition_status', 'label' => 'Condition', 'type' => 'select', 'required' => true, 'options' => ['Excellent' => 'Excellent', 'Good' => 'Good', 'Fair' => 'Fair', 'Needs Conservation' => 'Needs Conservation']],
        ['name' => 'location', 'label' => 'Location'],
        ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'wide' => true],
    ],
]);
