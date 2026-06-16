<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/advanced.php';
require_auth([ROLE_ADMIN, ROLE_LIBRARY, ROLE_MUSEUM]);

$appointment = fetch_rows('appointments', 'id DESC', 1)[0] ?? null;
render_header('Appointment Slip', ['body_class' => 'bg-slate-100 text-slate-950']);
?>
<main class="grid min-h-dvh place-items-center p-6">
    <section class="w-full max-w-2xl rounded-lg border border-slate-200 bg-white p-6 shadow-panel">
        <div class="mb-4 flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
                <h1 class="text-xl font-black"><?= APP_NAME ?></h1>
                <p class="text-sm text-slate-600">Appointment Verification Slip</p>
            </div>
            <i class="fa-solid fa-calendar-check text-4xl text-brand"></i>
        </div>
        <?php if ($appointment): ?>
            <p class="text-sm font-bold uppercase text-slate-500">Appointment Code</p>
            <h2 class="text-3xl font-black"><?= e($appointment['appointment_code']) ?></h2>
            <div class="mt-4 grid gap-2 text-slate-700 sm:grid-cols-2">
                <p><strong>Name:</strong> <?= e($appointment['full_name']) ?></p>
                <p><strong>Service:</strong> <?= e($appointment['service_type']) ?></p>
                <p><strong>Date:</strong> <?= e($appointment['visit_date']) ?></p>
                <p><strong>Time:</strong> <?= e($appointment['visit_time'] ?? '') ?></p>
                <p><strong>Status:</strong> <?= e($appointment['status']) ?></p>
                <p><strong>Purpose:</strong> <?= e($appointment['purpose'] ?? '') ?></p>
            </div>
            <div class="mt-6 grid place-items-center rounded-lg border border-slate-200 bg-white p-4 text-center">
                <img class="h-52 w-52" src="<?= e(qr_data_uri((string) $appointment['appointment_code'])) ?>" alt="QR code for appointment <?= e($appointment['appointment_code']) ?>">
            </div>
        <?php else: ?>
            <p class="text-slate-600">Create an appointment record first.</p>
        <?php endif; ?>
        <button class="btn-primary mt-6 w-full" type="button" onclick="window.print()"><i class="fa-solid fa-print"></i> Print Slip</button>
    </section>
</main>
</body>
</html>
