<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';

render_crud_page([
    'self' => 'library/books.php',
    'title' => 'Books',
    'active' => 'books',
    'phase' => 'Phase 2.1',
    'description' => 'Book inventory records with accession numbers, availability, and shelf location.',
    'roles' => [ROLE_ADMIN, ROLE_LIBRARY],
    'table' => 'books',
    'fields' => [
        ['name' => 'accession_no', 'label' => 'Accession No.', 'required' => true],
        ['name' => 'title', 'label' => 'Title', 'required' => true],
        ['name' => 'author', 'label' => 'Author'],
        ['name' => 'category', 'label' => 'Category'],
        ['name' => 'shelf_location', 'label' => 'Shelf Location'],
        ['name' => 'total_copies', 'label' => 'Total Copies', 'type' => 'number', 'required' => true],
        ['name' => 'available_copies', 'label' => 'Available Copies', 'type' => 'number', 'required' => true],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['Available' => 'Available', 'Unavailable' => 'Unavailable', 'Archived' => 'Archived']],
    ],
]);
