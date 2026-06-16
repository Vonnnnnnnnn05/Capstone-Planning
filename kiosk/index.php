<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';
require_auth([ROLE_ADMIN, ROLE_MUSEUM, ROLE_LIBRARY, ROLE_KIOSK]);

$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $code = trim((string) ($_POST['verification_code'] ?? ''));

    try {
        if ($code === '') {
            throw new RuntimeException('Enter a member, visitor, or appointment code.');
        }

        $appointment = db()->prepare('SELECT appointment_code AS code, full_name, service_type, purpose FROM appointments WHERE appointment_code = :code LIMIT 1');
        $appointment->execute(['code' => $code]);
        $result = $appointment->fetch();

        if (!$result) {
            $member = db()->prepare('SELECT member_code AS code, full_name, membership_type AS service_type, "Member visit" AS purpose FROM members WHERE member_code = :code LIMIT 1');
            $member->execute(['code' => $code]);
            $result = $member->fetch();
        }

        if (!$result) {
            $visitor = db()->prepare('SELECT visitor_code AS code, full_name, visitor_type AS service_type, purpose FROM visitors WHERE visitor_code = :code LIMIT 1');
            $visitor->execute(['code' => $code]);
            $result = $visitor->fetch();
        }

        if (!$result) {
            throw new RuntimeException('No matching record found for this code.');
        }

        insert_row('logbook_entries', [
            'verification_code' => $code,
            'visitor_name' => $result['full_name'],
            'service_type' => $result['service_type'],
            'purpose' => $result['purpose'] ?? null,
            'verification_method' => 'Manual Code',
        ]);
        flash('success', 'Check-in recorded for ' . $result['full_name'] . '.');
    } catch (Throwable $exception) {
        flash('error', $exception->getMessage());
    }
}

render_app_shell_start('Kiosk Verification', 'kiosk');
?>
<section class="mx-auto max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
    <div class="mb-6 text-center">
        <i class="fa-solid fa-qrcode mb-4 text-5xl text-brand"></i>
        <h2 class="text-2xl font-black">Manual QR / Code Verification</h2>
        <p class="mt-2 text-slate-600">Enter an appointment, visitor, or member code to create an electronic logbook check-in.</p>
    </div>
    <form class="grid gap-4 sm:grid-cols-[1fr_auto]" method="post">
        <?= csrf_field() ?>
        <label class="form-label" for="verification_code">
            Verification Code
            <input class="form-control text-lg uppercase" id="verification_code" name="verification_code" placeholder="LMQ-APT-0001" required>
        </label>
        <button class="btn-primary self-end" type="submit"><i class="fa-solid fa-circle-check"></i> Verify</button>
    </form>
</section>
<?php render_app_shell_end(); ?>
