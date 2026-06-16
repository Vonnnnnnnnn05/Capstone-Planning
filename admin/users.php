<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/module.php';
require_auth([ROLE_ADMIN]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $roleId = (int) ($_POST['role_id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if ($name === '' || $email === '' || $roleId < 1) {
            throw new RuntimeException('Name, email, and role are required.');
        }
        if (($_POST['action'] ?? 'create') === 'delete') {
            delete_row('users', (int) ($_POST['id'] ?? 0));
            flash('success', 'User deleted.');
        } elseif (($_POST['action'] ?? 'create') === 'update') {
            $fields = ['role_id' => $roleId, 'name' => $name, 'email' => $email, 'is_active' => (int) ($_POST['is_active'] ?? 1)];
            if ($password !== '') {
                $fields['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            }
            update_row('users', (int) ($_POST['id'] ?? 0), $fields);
            flash('success', 'User updated.');
        } else {
            insert_row('users', [
                'role_id' => $roleId,
                'name' => $name,
                'email' => $email,
                'password_hash' => password_hash($password !== '' ? $password : 'password', PASSWORD_DEFAULT),
                'is_active' => (int) ($_POST['is_active'] ?? 1),
            ]);
            flash('success', 'User created.');
        }
    } catch (Throwable $exception) {
        flash('error', $exception->getMessage());
    }
    redirect('admin/users.php');
}

$roles = fetch_rows('roles', 'name ASC');
$users = [];
try {
    $users = db()->query('SELECT users.*, roles.name AS role_name FROM users INNER JOIN roles ON roles.id = users.role_id ORDER BY users.id DESC')->fetchAll();
} catch (Throwable) {}

render_app_shell_start('Users & Roles', 'users');
?>
<section class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
    <div>
        <p class="text-sm font-bold uppercase text-brand">Phase 1.2</p>
        <h2 class="text-2xl font-black">Role-Based Access Control</h2>
        <p class="mt-1 text-slate-600">Create staff, kiosk, and member accounts mapped to system roles.</p>
    </div>
    <button class="btn-primary" type="button" data-modal-open="userModal"><i class="fa-solid fa-user-plus"></i> Add User</button>
</section>
<section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left">Name</th><th class="px-4 py-3 text-left">Email</th><th class="px-4 py-3 text-left">Role</th><th class="px-4 py-3 text-left">Status</th><th></th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        <?php foreach ($users as $user): ?>
            <tr>
                <td class="px-4 py-3"><?= e($user['name']) ?></td>
                <td class="px-4 py-3"><?= e($user['email']) ?></td>
                <td class="px-4 py-3"><?= e($user['role_name']) ?></td>
                <td class="px-4 py-3"><?= ((int) $user['is_active'] === 1) ? 'Active' : 'Inactive' ?></td>
                <td class="px-4 py-3 text-right">
                    <form method="post" onsubmit="return confirm('Delete this user?')">
                        <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($user['id']) ?>">
                        <button class="icon-btn danger" type="submit" aria-label="Delete user"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<div id="userModal" class="modal hidden" role="dialog" aria-modal="true">
    <div class="modal-panel max-w-2xl">
        <div class="modal-header"><h2 class="text-lg font-black">Add User</h2><button class="icon-btn" type="button" data-modal-close><i class="fa-solid fa-xmark"></i></button></div>
        <form method="post">
            <?= csrf_field() ?><input type="hidden" name="action" value="create">
            <div class="grid gap-4 p-5 md:grid-cols-2">
                <label class="form-label">Name<input class="form-control" name="name" required></label>
                <label class="form-label">Email<input class="form-control" name="email" type="email" required></label>
                <label class="form-label">Password<input class="form-control" name="password" type="password" placeholder="Default: password"></label>
                <label class="form-label">Role<select class="form-control" name="role_id" required><?php foreach ($roles as $role): ?><option value="<?= e($role['id']) ?>"><?= e($role['name']) ?></option><?php endforeach; ?></select></label>
            </div>
            <div class="modal-actions"><button class="btn-secondary" type="button" data-modal-close>Cancel</button><button class="btn-primary" type="submit">Save</button></div>
        </form>
    </div>
</div>
<?php render_app_shell_end(); ?>
