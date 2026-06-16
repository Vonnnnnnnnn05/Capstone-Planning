<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';
require_auth([ROLE_ADMIN, ROLE_MUSEUM]);
render_app_shell_start('Museum Dashboard', 'museum-dashboard');
?>
<section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    <?php metric_card('Artifacts', count_table('artifacts'), 'fa-landmark-dome'); ?>
    <?php metric_card('Appointments', count_table('appointments', "service_type LIKE '%Museum%'"), 'fa-calendar-check'); ?>
    <?php metric_card('Logbook Entries', count_table('logbook_entries', "service_type LIKE '%Museum%'"), 'fa-clipboard-list'); ?>
    <?php metric_card('Feedback', count_table('feedback', "service_type LIKE '%Museum%'"), 'fa-comment-dots'); ?>
</section>
<section class="mt-6 rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
    <h2 class="text-lg font-black">Museum Workflow</h2>
    <p class="mt-2 text-slate-600">Manage artifacts, appointment monitoring, visitor verification, logbook records, and feedback evaluation.</p>
</section>
<?php render_app_shell_end(); ?>
