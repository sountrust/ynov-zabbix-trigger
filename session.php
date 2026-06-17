<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(): void
{
    if (empty($_SESSION['user'])) {
        header('Location: /login.php');
        exit;
    }
}

function refreshUserContext(): void
{
    session_regenerate_id(true);

    $_SESSION['user_context'] = [
        'user' => $_SESSION['user'] ?? 'guest',
        'last_seen' => date('c'),
        'dashboard_cache' => base64_encode(random_bytes(1024 * 512)) // ~512 KB
    ];
}
