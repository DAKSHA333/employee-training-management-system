<?php
function start_session_if_needed(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function is_logged_in(): bool
{
    start_session_if_needed();
    return isset($_SESSION['user_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: /dbms/login.php');
        exit;
    }
}

function current_role(): string
{
    start_session_if_needed();
    return $_SESSION['role'] ?? '';
}

function require_role(array $roles): void
{
    require_login();
    if (!in_array(current_role(), $roles, true)) {
        header('Location: /dbms/dashboard.php?error=unauthorized');
        exit;
    }
}

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function flash(string $type, string $message): void
{
    start_session_if_needed();
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    start_session_if_needed();
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function active_class(string $section): string
{
    $path = $_SERVER['REQUEST_URI'] ?? '';
    return strpos($path, "/$section/") !== false ? 'active' : '';
}
?>
