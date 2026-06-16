<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/advanced.php';
require_auth([ROLE_ADMIN]);
mark_overdue_transactions();
render_app_shell_start('Admin Dashboard', 'admin-dashboard');
?>
<section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    <?php metric_card('Appointments', count_table('appointments'), 'fa-calendar-check'); ?>
    <?php metric_card('Visitors', count_table('visitors'), 'fa-users'); ?>
    <?php metric_card('Members', count_table('members'), 'fa-id-card'); ?>
    <?php metric_card('Fines Collected', 'PHP ' . number_format(sum_table('fines', 'amount', "payment_status = 'Paid'"), 2), 'fa-coins', 'accent'); ?>
</section>
<section class="mt-6 grid gap-6 xl:grid-cols-2">
    <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-lg font-black">Operational Snapshot</h2>
        <div class="grid gap-3 sm:grid-cols-2">
            <?php metric_card('Books', count_table('books'), 'fa-book'); ?>
            <?php metric_card('Artifacts', count_table('artifacts'), 'fa-landmark'); ?>
            <?php metric_card('Borrowed Books', count_table('borrowing_transactions', "status IN ('Borrowed', 'Overdue')"), 'fa-arrow-right-arrow-left'); ?>
            <?php metric_card('Returned Books', count_table('borrowing_transactions', "status = 'Returned'"), 'fa-rotate-left'); ?>
            <?php metric_card('Library Visits', count_table('logbook_entries', "service_type LIKE '%Library%'"), 'fa-book-open-reader'); ?>
            <?php metric_card('Museum Visits', count_table('logbook_entries', "service_type LIKE '%Museum%'"), 'fa-building-columns'); ?>
        </div>
    </article>
    <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-lg font-black">Advanced Features Active</h2>
        <ul class="grid gap-3 text-slate-700">
            <li class="rounded-lg bg-slate-50 p-3"><strong>QR:</strong> Printable member IDs and appointment slips now render real QR images through Composer.</li>
            <li class="rounded-lg bg-slate-50 p-3"><strong>Email:</strong> Appointment saves create notification records and send mail when SMTP env values are configured.</li>
            <li class="rounded-lg bg-slate-50 p-3"><strong>Borrowing:</strong> Inventory, returns, overdue status, and fines are recalculated automatically.</li>
        </ul>
    </article>
</section>
<?php render_app_shell_end(); ?>
