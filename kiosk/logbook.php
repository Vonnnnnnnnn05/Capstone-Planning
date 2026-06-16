<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';
require_auth([ROLE_ADMIN, ROLE_MUSEUM, ROLE_LIBRARY, ROLE_KIOSK]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        db()->prepare('UPDATE logbook_entries SET time_out = NOW() WHERE id = :id')->execute(['id' => (int) ($_POST['id'] ?? 0)]);
        flash('success', 'Check-out time recorded.');
    } catch (Throwable $exception) {
        flash('error', $exception->getMessage());
    }
    redirect('kiosk/logbook.php');
}

$rows = fetch_rows('logbook_entries', 'time_in DESC');
render_app_shell_start('Electronic Logbook', 'logbook');
?>
<section class="mb-6">
    <p class="text-sm font-bold uppercase text-brand">Phase 5.1 - 5.3</p>
    <h2 class="text-2xl font-black">Visit History</h2>
    <p class="mt-1 text-slate-600">Check-in, check-out, visitor identity, purpose, and verification method records.</p>
</section>
<section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left">Code</th><th class="px-4 py-3 text-left">Name</th><th class="px-4 py-3 text-left">Service</th><th class="px-4 py-3 text-left">Time In</th><th class="px-4 py-3 text-left">Time Out</th><th></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td class="px-4 py-3"><?= e($row['verification_code']) ?></td>
                    <td class="px-4 py-3"><?= e($row['visitor_name']) ?></td>
                    <td class="px-4 py-3"><?= e($row['service_type']) ?></td>
                    <td class="px-4 py-3"><?= e($row['time_in']) ?></td>
                    <td class="px-4 py-3"><?= e($row['time_out'] ?? 'Inside') ?></td>
                    <td class="px-4 py-3 text-right">
                        <?php if (empty($row['time_out'])): ?>
                            <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($row['id']) ?>"><button class="btn-secondary" type="submit">Check Out</button></form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php render_app_shell_end(); ?>
