<?php
declare(strict_types=1);

require_once __DIR__ . '/../session/auth.php';

function render_header(string $title, array $options = []): void
{
    $bodyClass = $options['body_class'] ?? 'bg-slate-100 text-slate-950';
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> | <?= APP_NAME ?></title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            brand: '#176b87',
                            brandDark: '#104f63',
                            accent: '#d9a441',
                            ink: '#18212f'
                        },
                        boxShadow: {
                            panel: '0 12px 30px rgba(15, 23, 42, 0.08)'
                        }
                    }
                }
            };
        </script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link rel="stylesheet" href="<?= e(public_path('assets/css/style.css')) ?>">
    </head>
    <body class="<?= e($bodyClass) ?>">
    <?php
}

function render_app_shell_start(string $title, string $active = ''): void
{
    $user = current_user();
    render_header($title);
    ?>
    <div class="min-h-dvh lg:grid lg:grid-cols-[280px_1fr]">
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 hidden w-72 border-r border-slate-200 bg-white lg:block">
            <div class="flex h-16 items-center gap-3 border-b border-slate-200 px-5">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-brand text-white"><i class="fa-solid fa-qrcode"></i></span>
                <div>
                    <strong class="block leading-tight"><?= APP_NAME ?></strong>
                    <span class="text-xs font-semibold uppercase text-slate-500">Native PHP MVP</span>
                </div>
            </div>
            <nav class="grid gap-1 p-4" aria-label="Sidebar navigation">
                <?php foreach (navigation_items() as $item): ?>
                    <?php if (!can_view_nav($item['roles'])) continue; ?>
                    <a class="nav-link <?= $active === $item['key'] ? 'nav-link-active' : '' ?>" href="<?= e(public_path($item['href'])) ?>">
                        <i class="fa-solid <?= e($item['icon']) ?>" aria-hidden="true"></i>
                        <span><?= e($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </aside>

        <div class="lg:col-start-2">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
                <div class="flex min-h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button id="sidebarButton" class="grid min-h-11 min-w-11 place-items-center rounded-lg border border-slate-200 text-slate-700 lg:hidden" type="button" aria-label="Open menu">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <div>
                            <h1 class="text-xl font-black"><?= e($title) ?></h1>
                            <p class="text-sm text-slate-500"><?= e($user['role_name'] ?? 'Guest') ?></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden text-right text-sm sm:block">
                            <strong class="block"><?= e($user['name'] ?? 'Visitor') ?></strong>
                            <span class="text-slate-500"><?= e($user['email'] ?? '') ?></span>
                        </span>
                        <a class="btn-secondary" href="<?= e(public_path('session/logout.php')) ?>">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span class="hidden sm:inline">Logout</span>
                        </a>
                    </div>
                </div>
            </header>
            <main class="px-4 py-6 sm:px-6 lg:px-8">
                <?php render_flash_messages(); ?>
    <?php
}

function render_app_shell_end(): void
{
    ?>
            </main>
        </div>
    </div>
    <script src="<?= e(public_path('assets/js/app.js')) ?>"></script>
    </body>
    </html>
    <?php
}

function render_flash_messages(): void
{
    foreach (['success' => 'green', 'error' => 'red', 'warning' => 'amber'] as $key => $color) {
        $message = flash($key);
        if (!$message) {
            continue;
        }
        ?>
        <div class="mb-5 rounded-lg border border-<?= $color ?>-200 bg-<?= $color ?>-50 px-4 py-3 font-semibold text-<?= $color ?>-800" role="alert">
            <?= e($message) ?>
        </div>
        <?php
    }
}

function navigation_items(): array
{
    return [
        ['key' => 'admin-dashboard', 'label' => 'Admin Dashboard', 'href' => 'admin/dashboard.php', 'icon' => 'fa-chart-pie', 'roles' => [ROLE_ADMIN]],
        ['key' => 'users', 'label' => 'Users & Roles', 'href' => 'admin/users.php', 'icon' => 'fa-users-gear', 'roles' => [ROLE_ADMIN]],
        ['key' => 'notifications', 'label' => 'Notifications', 'href' => 'admin/notifications.php', 'icon' => 'fa-bell', 'roles' => [ROLE_ADMIN]],
        ['key' => 'library-dashboard', 'label' => 'Library Dashboard', 'href' => 'library/dashboard.php', 'icon' => 'fa-book-open', 'roles' => [ROLE_ADMIN, ROLE_LIBRARY]],
        ['key' => 'books', 'label' => 'Books', 'href' => 'library/books.php', 'icon' => 'fa-book', 'roles' => [ROLE_ADMIN, ROLE_LIBRARY]],
        ['key' => 'members', 'label' => 'Members', 'href' => 'library/members.php', 'icon' => 'fa-id-card', 'roles' => [ROLE_ADMIN, ROLE_LIBRARY]],
        ['key' => 'borrowing', 'label' => 'Borrowing', 'href' => 'library/borrowing.php', 'icon' => 'fa-arrow-right-arrow-left', 'roles' => [ROLE_ADMIN, ROLE_LIBRARY]],
        ['key' => 'fines', 'label' => 'Fines', 'href' => 'library/fines.php', 'icon' => 'fa-coins', 'roles' => [ROLE_ADMIN, ROLE_LIBRARY]],
        ['key' => 'museum-dashboard', 'label' => 'Museum Dashboard', 'href' => 'museum/dashboard.php', 'icon' => 'fa-building-columns', 'roles' => [ROLE_ADMIN, ROLE_MUSEUM]],
        ['key' => 'artifacts', 'label' => 'Artifacts', 'href' => 'museum/artifacts.php', 'icon' => 'fa-landmark-dome', 'roles' => [ROLE_ADMIN, ROLE_MUSEUM]],
        ['key' => 'appointments', 'label' => 'Appointments', 'href' => 'visitor/appointments.php', 'icon' => 'fa-calendar-check', 'roles' => [ROLE_ADMIN, ROLE_MUSEUM, ROLE_LIBRARY, ROLE_MEMBER, ROLE_VISITOR]],
        ['key' => 'visitor-register', 'label' => 'Visitor Registration', 'href' => 'visitor/register.php', 'icon' => 'fa-user-plus', 'roles' => [ROLE_ADMIN, ROLE_MUSEUM, ROLE_LIBRARY, ROLE_MEMBER, ROLE_VISITOR]],
        ['key' => 'kiosk', 'label' => 'Kiosk Verification', 'href' => 'kiosk/index.php', 'icon' => 'fa-qrcode', 'roles' => [ROLE_ADMIN, ROLE_MUSEUM, ROLE_LIBRARY, ROLE_KIOSK]],
        ['key' => 'logbook', 'label' => 'Electronic Logbook', 'href' => 'kiosk/logbook.php', 'icon' => 'fa-clipboard-list', 'roles' => [ROLE_ADMIN, ROLE_MUSEUM, ROLE_LIBRARY, ROLE_KIOSK]],
        ['key' => 'feedback', 'label' => 'Feedback', 'href' => 'visitor/feedback.php', 'icon' => 'fa-comment-dots', 'roles' => [ROLE_ADMIN, ROLE_MUSEUM, ROLE_LIBRARY, ROLE_MEMBER, ROLE_VISITOR]],
        ['key' => 'reports', 'label' => 'Reports', 'href' => 'reports/index.php', 'icon' => 'fa-file-lines', 'roles' => [ROLE_ADMIN, ROLE_MUSEUM, ROLE_LIBRARY]],
    ];
}

function can_view_nav(array $roles): bool
{
    $role = user_role();
    return $role !== null && in_array($role, $roles, true);
}

function metric_card(string $label, int|string $value, string $icon, string $tone = 'brand'): void
{
    ?>
    <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-wide text-slate-500"><?= e($label) ?></p>
                <strong class="mt-2 block text-3xl text-slate-950"><?= e($value) ?></strong>
            </div>
            <span class="grid h-12 w-12 place-items-center rounded-lg bg-<?= e($tone) ?>/10 text-xl text-<?= e($tone) ?>">
                <i class="fa-solid <?= e($icon) ?>" aria-hidden="true"></i>
            </span>
        </div>
    </article>
    <?php
}
