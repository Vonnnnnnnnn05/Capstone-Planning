<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/advanced.php';
require_auth([ROLE_ADMIN, ROLE_LIBRARY]);

mark_overdue_transactions();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? 'create');
    $data = [
        'transaction_code' => trim((string) ($_POST['transaction_code'] ?? '')) ?: 'LMQ-BOR-' . strtoupper(bin2hex(random_bytes(3))),
        'member_code' => trim((string) ($_POST['member_code'] ?? '')),
        'accession_no' => trim((string) ($_POST['accession_no'] ?? '')),
        'borrowed_at' => trim((string) ($_POST['borrowed_at'] ?? date('Y-m-d'))),
        'due_at' => trim((string) ($_POST['due_at'] ?? '')),
        'returned_at' => trim((string) ($_POST['returned_at'] ?? '')) ?: null,
        'status' => trim((string) ($_POST['status'] ?? 'Borrowed')),
        'notes' => trim((string) ($_POST['notes'] ?? '')) ?: null,
    ];

    try {
        if ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $statement = db()->prepare('SELECT * FROM borrowing_transactions WHERE id = :id LIMIT 1');
            $statement->execute(['id' => $id]);
            $row = $statement->fetch();
            if ($row && active_borrow_status((string) $row['status'])) {
                adjust_book_copies((string) $row['accession_no'], 1);
            }
            delete_row('borrowing_transactions', $id);
            flash('success', 'Borrowing transaction deleted.');
        } elseif ($action === 'update') {
            update_borrowing((int) ($_POST['id'] ?? 0), $data);
            flash('success', 'Borrowing transaction updated. Inventory and fines were recalculated.');
        } else {
            create_borrowing($data);
            flash('success', 'Borrowing transaction created. Inventory was updated.');
        }
    } catch (Throwable $exception) {
        flash('error', $exception->getMessage());
    }

    redirect('library/borrowing.php');
}

$rows = fetch_rows('borrowing_transactions', 'id DESC');
render_app_shell_start('Borrowing Transactions', 'borrowing');
?>
<section class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
    <div>
        <p class="text-sm font-bold uppercase text-brand">Phase 3.1 - 3.3 Advanced</p>
        <h2 class="text-2xl font-black">Borrow And Return Workflow</h2>
        <p class="mt-1 text-slate-600">Borrowing now validates member/book codes, updates inventory, marks overdue records, and creates fines automatically.</p>
    </div>
    <button class="btn-primary" type="button" data-modal-open="borrowModal"><i class="fa-solid fa-plus"></i> Add Transaction</button>
</section>

<section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-black uppercase text-slate-500">Code</th>
                <th class="px-4 py-3 text-left text-xs font-black uppercase text-slate-500">Member</th>
                <th class="px-4 py-3 text-left text-xs font-black uppercase text-slate-500">Book</th>
                <th class="px-4 py-3 text-left text-xs font-black uppercase text-slate-500">Due</th>
                <th class="px-4 py-3 text-left text-xs font-black uppercase text-slate-500">Returned</th>
                <th class="px-4 py-3 text-left text-xs font-black uppercase text-slate-500">Status</th>
                <th class="px-4 py-3 text-right text-xs font-black uppercase text-slate-500">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td class="px-4 py-3"><?= e($row['transaction_code']) ?></td>
                    <td class="px-4 py-3"><?= e($row['member_code']) ?></td>
                    <td class="px-4 py-3"><?= e($row['accession_no']) ?></td>
                    <td class="px-4 py-3"><?= e($row['due_at']) ?></td>
                    <td class="px-4 py-3"><?= e($row['returned_at'] ?? '') ?></td>
                    <td class="px-4 py-3"><span class="rounded-lg bg-slate-100 px-3 py-1 text-sm font-bold"><?= e($row['status']) ?></span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <button class="icon-btn" type="button" data-fill-modal='<?= e(json_encode($row, JSON_THROW_ON_ERROR)) ?>' data-modal-open="editBorrowModal" aria-label="Edit transaction"><i class="fa-solid fa-pen"></i></button>
                            <form method="post" onsubmit="return confirm('Delete this transaction?')">
                                <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($row['id']) ?>">
                                <button class="icon-btn danger" type="submit" aria-label="Delete transaction"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
$fields = [
    ['name' => 'transaction_code', 'label' => 'Transaction Code'],
    ['name' => 'member_code', 'label' => 'Member Code', 'required' => true],
    ['name' => 'accession_no', 'label' => 'Book Accession No.', 'required' => true],
    ['name' => 'borrowed_at', 'label' => 'Borrowed Date', 'type' => 'date', 'required' => true],
    ['name' => 'due_at', 'label' => 'Due Date', 'type' => 'date', 'required' => true],
    ['name' => 'returned_at', 'label' => 'Returned Date', 'type' => 'date'],
    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['Requested' => 'Requested', 'Borrowed' => 'Borrowed', 'Returned' => 'Returned', 'Overdue' => 'Overdue', 'Cancelled' => 'Cancelled']],
    ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea', 'wide' => true],
];
render_record_modal('borrowModal', 'Add Borrowing Transaction', 'create', $fields);
render_record_modal('editBorrowModal', 'Edit Borrowing Transaction', 'update', $fields, true);
render_app_shell_end();
