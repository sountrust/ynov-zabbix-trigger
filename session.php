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
    $_SESSION['user_context'] = [
        'user' => $_SESSION['user'] ?? 'guest',
        'last_seen' => date('c')
    ];

    $dir = __DIR__ . '/storage/session-cache';

    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $file = $dir . '/cache_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.bin';

    file_put_contents($file, random_bytes(1024 * 1024 * 5));
}
