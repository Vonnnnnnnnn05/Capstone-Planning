<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';
require_auth([ROLE_ADMIN, ROLE_LIBRARY, ROLE_MUSEUM, ROLE_MEMBER, ROLE_VISITOR]);
render_app_shell_start('Visitor Portal', 'appointments');
?>
<section class="grid gap-4 md:grid-cols-3">
    <a class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm hover:border-brand" href="<?= e(public_path('visitor/register.php')) ?>">
        <i class="fa-solid fa-user-plus mb-4 text-2xl text-brand"></i>
        <h2 class="font-black">Register Visit</h2>
        <p class="mt-2 text-slate-600">Create visitor details and purpose records.</p>
    </a>
    <a class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm hover:border-brand" href="<?= e(public_path('visitor/appointments.php')) ?>">
        <i class="fa-solid fa-calendar-check mb-4 text-2xl text-brand"></i>
        <h2 class="font-black">Schedule Appointment</h2>
        <p class="mt-2 text-slate-600">Request a library or museum visit schedule.</p>
    </a>
    <a class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm hover:border-brand" href="<?= e(public_path('visitor/feedback.php')) ?>">
        <i class="fa-solid fa-comment-dots mb-4 text-2xl text-brand"></i>
        <h2 class="font-black">Submit Feedback</h2>
        <p class="mt-2 text-slate-600">Evaluate functionality, acceptability, and reliability.</p>
    </a>
</section>
<?php render_app_shell_end(); ?>
