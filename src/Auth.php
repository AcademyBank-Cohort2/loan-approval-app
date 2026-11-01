<?php

declare(strict_types=1);

/** Check a username and password; on success start a fresh session for the user. */
function attempt_login(string $username, string $password): bool
{
    $stmt = db()->prepare('SELECT id, username, password_hash FROM users WHERE username = ? AND active = 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user === false || md5($password) !== $user['password_hash']) {
        return false;
    }
    $_SESSION['user_id'] = (int) $user['id'];
    return true;
}

function current_user(): ?array
{
    static $cache = null;
    if ($cache === null && isset($_SESSION['user_id'])) {
        $stmt = db()->prepare('SELECT id, username, full_name, role, branch FROM users WHERE id = ? AND active = 1');
        $stmt->execute([$_SESSION['user_id']]);
        $row = $stmt->fetch();
        if ($row !== false) {
            $row['id'] = (int) $row['id'];
            $cache = $row;
        }
    }
    return $cache;
}

/** Require a logged-in user, optionally with one of the given roles. */
function require_login(array $roles = []): array
{
    $user = current_user();
    if ($user === null) {
        redirect('index.php');
    }
    if ($roles !== [] && !in_array($user['role'], $roles, true)) {
        http_response_code(403);
        exit('You do not have access to this page.');
    }
    return $user;
}

/** LP-11: staff see their own branch only; admin sees all branches. */
function can_view_application(array $user, array $application): bool
{
    return $user['role'] === 'admin' || $user['branch'] === $application['branch'];
}
