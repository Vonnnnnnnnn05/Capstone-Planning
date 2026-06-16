<?php
declare(strict_types=1);

require_once __DIR__ . '/../session/auth.php';

if (is_logged_in()) {
    redirect(dashboard_path_for_role(user_role() ?? ROLE_VISITOR));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    try {
        if (login(trim((string) ($_POST['email'] ?? '')), (string) ($_POST['password'] ?? ''))) {
            redirect(dashboard_path_for_role(user_role() ?? ROLE_VISITOR));
        }

        flash('error', 'Invalid email or password.');
    } catch (Throwable) {
        flash('error', 'Database connection failed. Import assets/sql/schema.sql in phpMyAdmin, then try again.');
    }
}

require_once __DIR__ . '/../includes/layout.php';
render_header('Login', ['body_class' => 'bg-slate-100 text-slate-950']);
?>
<main class="grid min-h-dvh place-items-center px-4 py-10">
    <section class="w-full max-w-md rounded-lg border border-slate-200 bg-white p-6 shadow-panel">
        <div class="mb-6 text-center">
            <span class="mx-auto mb-4 grid h-14 w-14 place-items-center rounded-lg bg-brand text-2xl text-white"><i class="fa-solid fa-qrcode"></i></span>
            <h1 class="text-2xl font-black">Login to <?= APP_NAME ?></h1>
            <p class="mt-2 text-slate-600">Use seeded accounts after importing the schema. Password: <strong>password</strong></p>
        </div>
        <?php render_flash_messages(); ?>
        <form class="grid gap-4" method="post">
            <?= csrf_field() ?>
            <label class="form-label" for="email">Email
                <input class="form-control" id="email" name="email" type="email" value="admin@libmusetrack.local" required>
            </label>
            <label class="form-label" for="password">Password
                <input class="form-control" id="password" name="password" type="password" value="password" required>
            </label>
            <button class="btn-primary w-full" type="submit"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
            <a class="btn-secondary w-full" href="<?= e(public_path('index.php')) ?>">Back to public page</a>
        </form>
    </section>
</main>
</body>
</html>
