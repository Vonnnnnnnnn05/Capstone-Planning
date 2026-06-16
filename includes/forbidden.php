<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
render_header('Access denied');
?>
<main class="grid min-h-dvh place-items-center bg-slate-100 px-4">
    <section class="w-full max-w-lg rounded-lg border border-slate-200 bg-white p-8 text-center shadow-panel">
        <i class="fa-solid fa-lock mb-5 text-4xl text-brand" aria-hidden="true"></i>
        <h1 class="text-3xl font-black">Access denied</h1>
        <p class="mt-3 text-slate-600">Your account does not have permission to open this page.</p>
        <a class="btn-primary mt-6 inline-flex" href="<?= e(public_path(dashboard_path_for_role(user_role() ?? ROLE_VISITOR))) ?>">Back to dashboard</a>
    </section>
</main>
</body>
</html>
