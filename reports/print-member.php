<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/advanced.php';
require_auth([ROLE_ADMIN, ROLE_LIBRARY]);

$member = fetch_rows('members', 'id DESC', 1)[0] ?? null;
render_header('Printable Member ID', ['body_class' => 'bg-slate-100 text-slate-950']);
?>
<main class="grid min-h-dvh place-items-center p-6">
    <section class="w-full max-w-lg rounded-lg border border-slate-200 bg-white p-6 shadow-panel">
        <div class="mb-4 flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
                <h1 class="text-xl font-black"><?= APP_NAME ?></h1>
                <p class="text-sm text-slate-600">Library Member ID</p>
            </div>
            <i class="fa-solid fa-qrcode text-4xl text-brand"></i>
        </div>
        <?php if ($member): ?>
            <p class="text-sm font-bold uppercase text-slate-500">Member Code</p>
            <h2 class="text-3xl font-black"><?= e($member['member_code']) ?></h2>
            <div class="mt-4 grid gap-2 text-slate-700">
                <p><strong>Name:</strong> <?= e($member['full_name']) ?></p>
                <p><strong>Type:</strong> <?= e($member['membership_type']) ?></p>
                <p><strong>Status:</strong> <?= e($member['status']) ?></p>
            </div>
            <div class="mt-6 grid place-items-center rounded-lg border border-slate-200 bg-white p-4 text-center">
                <img class="h-52 w-52" src="<?= e(qr_data_uri((string) $member['member_code'])) ?>" alt="QR code for member <?= e($member['member_code']) ?>">
            </div>
        <?php else: ?>
            <p class="text-slate-600">Create a member record first.</p>
        <?php endif; ?>
        <button class="btn-primary mt-6 w-full" type="button" onclick="window.print()"><i class="fa-solid fa-print"></i> Print ID</button>
    </section>
</main>
</body>
</html>
