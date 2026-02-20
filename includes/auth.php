<?php
// Authentication and authorization helpers

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function currentUserRole(): ?string
{
    return $_SESSION['user_role'] ?? null;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin(): void
{
    requireLogin();
    if (currentUserRole() !== 'admin') {
        header('HTTP/1.1 403 Forbidden');
        echo 'Access denied.';
        exit;
    }
}

function redirectWithMessage(string $location, string $type, string $message): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'][$type][] = $message;
    header('Location: ' . $location);
    exit;
}

function displayFlashMessages(): void
{
    if (empty($_SESSION['flash'])) {
        return;
    }
    foreach ($_SESSION['flash'] as $type => $messages) {
        foreach ($messages as $msg) {
            $class = $type === 'success' ? 'alert-success' : 'alert-error';
            echo '<div class="alert ' . $class . '">' . htmlspecialchars($msg) . '</div>';
        }
    }
    unset($_SESSION['flash']);
}
