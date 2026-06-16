<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

const ROLE_ADMIN = 'admin';
const ROLE_LIBRARY = 'library_staff';
const ROLE_MUSEUM = 'museum_staff';
const ROLE_MEMBER = 'member';
const ROLE_VISITOR = 'visitor';
const ROLE_KIOSK = 'kiosk';

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name('libmusetrack_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function user_role(): ?string
{
    $user = current_user();
    return is_array($user) ? ($user['role_slug'] ?? null) : null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function login(string $email, string $password): bool
{
    $statement = db()->prepare(
        'SELECT users.id, users.name, users.email, users.password_hash, roles.name AS role_name, roles.slug AS role_slug
         FROM users
         INNER JOIN roles ON roles.id = users.role_id
         WHERE users.email = :email AND users.is_active = 1
         LIMIT 1'
    );
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, (string) $user['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role_name' => $user['role_name'],
        'role_slug' => $user['role_slug'],
    ];

    return true;
}

function logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool) $params['secure'], (bool) $params['httponly']);
    }

    session_destroy();
}

function require_auth(array $roles = []): void
{
    if (!is_logged_in()) {
        flash('error', 'Please login to continue.');
        redirect('session/login.php');
    }

    if ($roles !== [] && !in_array(user_role(), $roles, true)) {
        http_response_code(403);
        require base_path('includes/forbidden.php');
        exit;
    }
}

function dashboard_path_for_role(string $role): string
{
    return match ($role) {
        ROLE_ADMIN => 'admin/dashboard.php',
        ROLE_LIBRARY => 'library/dashboard.php',
        ROLE_MUSEUM => 'museum/dashboard.php',
        ROLE_MEMBER, ROLE_VISITOR => 'visitor/dashboard.php',
        ROLE_KIOSK => 'kiosk/index.php',
        default => 'index.php',
    };
}

start_secure_session();
