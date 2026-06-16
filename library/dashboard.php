<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/advanced.php';
require_auth([ROLE_ADMIN, ROLE_LIBRARY]);
mark_overdue_transactions();
render_app_shell_start('Library Dashboard', 'library-dashboard');
?>
<section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    <?php metric_card('Books', count_table('books'), 'fa-book'); ?>
    <?php metric_card('Available Books', count_table('books', "status = 'Available'"), 'fa-circle-check'); ?>
    <?php metric_card('Members', count_table('members'), 'fa-id-card'); ?>
    <?php metric_card('Overdue', count_table('borrowing_transactions', "status = 'Overdue'"), 'fa-triangle-exclamation', 'accent'); ?>
</section>
<section class="mt-6 rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
    <h2 class="text-lg font-black">Library Workflow</h2>
    <p class="mt-2 text-slate-600">Manage books, borrower records, borrowing approvals, returns, and overdue fines from the sidebar modules.</p>
</section>
<?php render_app_shell_end(); ?>
