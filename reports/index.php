<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';
require_auth([ROLE_ADMIN, ROLE_LIBRARY, ROLE_MUSEUM]);

$reportMap = [
    'books' => ['title' => 'Books Report', 'table' => 'books', 'columns' => ['accession_no', 'title', 'author', 'category', 'status']],
    'artifacts' => ['title' => 'Artifacts Report', 'table' => 'artifacts', 'columns' => ['artifact_code', 'name', 'collection', 'condition_status', 'location']],
    'members' => ['title' => 'Borrowers Report', 'table' => 'members', 'columns' => ['member_code', 'full_name', 'email', 'membership_type', 'status']],
    'borrowing' => ['title' => 'Borrowing Report', 'table' => 'borrowing_transactions', 'columns' => ['transaction_code', 'member_code', 'accession_no', 'borrowed_at', 'due_at', 'status']],
    'fines' => ['title' => 'Fines Collection Report', 'table' => 'fines', 'columns' => ['transaction_code', 'member_code', 'amount', 'reason', 'payment_status']],
    'appointments' => ['title' => 'Appointment List', 'table' => 'appointments', 'columns' => ['appointment_code', 'full_name', 'service_type', 'visit_date', 'status']],
    'logbook' => ['title' => 'Visitor Logbook Report', 'table' => 'logbook_entries', 'columns' => ['verification_code', 'visitor_name', 'service_type', 'time_in', 'time_out']],
];

$selected = $_GET['report'] ?? 'books';
$report = $reportMap[$selected] ?? $reportMap['books'];
$rows = fetch_rows($report['table'], 'id DESC', 500);

render_app_shell_start('Reports', 'reports');
?>
<section class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <p class="text-sm font-bold uppercase text-brand">Phase 8.1 - 8.2</p>
        <h2 class="text-2xl font-black"><?= e($report['title']) ?></h2>
        <p class="mt-1 text-slate-600">Tabular reports with browser print support for MVP evaluation.</p>
    </div>
    <form class="flex flex-col gap-3 sm:flex-row" method="get">
        <select class="form-control" name="report">
            <?php foreach ($reportMap as $key => $item): ?>
                <option value="<?= e($key) ?>" <?= $selected === $key ? 'selected' : '' ?>><?= e($item['title']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn-secondary" type="submit"><i class="fa-solid fa-filter"></i> View</button>
        <button class="btn-primary" type="button" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
    </form>
</section>

<section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
            <tr>
                <?php foreach ($report['columns'] as $column): ?>
                    <th class="px-4 py-3 text-left text-xs font-black uppercase text-slate-500"><?= e(str_replace('_', ' ', $column)) ?></th>
                <?php endforeach; ?>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php if ($rows === []): ?><tr><td class="px-4 py-8 text-center text-slate-500" colspan="<?= count($report['columns']) ?>">No report records yet.</td></tr><?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($report['columns'] as $column): ?>
                        <td class="px-4 py-3 text-sm"><?= e($row[$column] ?? '') ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="mt-6 grid gap-4 md:grid-cols-3">
    <a class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm hover:border-brand" href="<?= e(public_path('reports/print-member.php')) ?>">
        <i class="fa-solid fa-id-card mb-3 text-2xl text-brand"></i>
        <h3 class="font-black">Printable Member ID</h3>
    </a>
    <a class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm hover:border-brand" href="<?= e(public_path('reports/print-appointment.php')) ?>">
        <i class="fa-solid fa-calendar-check mb-3 text-2xl text-brand"></i>
        <h3 class="font-black">Appointment Slip</h3>
    </a>
    <button class="rounded-lg border border-slate-200 bg-white p-5 text-left shadow-sm hover:border-brand" type="button" onclick="window.print()">
        <i class="fa-solid fa-file-invoice mb-3 text-2xl text-brand"></i>
        <h3 class="font-black">Print Current Report</h3>
    </button>
</section>
<?php render_app_shell_end(); ?>
