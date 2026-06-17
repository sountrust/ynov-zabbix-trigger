<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/session.php';

requireLogin();
refreshUserContext();

$reports = fetchReports();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Demo Dashboard</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <main class="container">
        <div class="topbar">
            <h1>Operations Dashboard</h1>
            <a href="/login.php?logout=1"></a>
        </div>

        <div class="card">
            <p><strong>User:</strong> <?= htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Server time:</strong> <?= date('Y-m-d H:i:s') ?></p>
        </div>

        <div class="card">
            <h2>Reports</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Created at</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($reports as $report): ?>
                    <tr>
                        <td><?= (int)$report['id'] ?></td>
                        <td><?= htmlspecialchars($report['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($report['status'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($report['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
