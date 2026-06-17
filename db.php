<?php

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host = getenv('DB_HOST') ?: 'db';
        $port = getenv('DB_PORT') ?: '3306';
        $dbname = getenv('DB_NAME') ?: 'demoapp';
        $user = getenv('DB_USER') ?: 'demo';
        $pass = getenv('DB_PASS') ?: 'demo';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    return $pdo;
}

function fetchReports(): array
{
    $stmt = db()->query("SELECT id, title, status, created_at FROM reports ORDER BY id DESC");
    return $stmt->fetchAll();
}
