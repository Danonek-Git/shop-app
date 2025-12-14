<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_admin();

// wszystkie zamówienia
$stmt = $pdo->query("
    SELECT o.id, o.created_at, u.name AS user_name,
           SUM(oi.quantity * oi.unit_price) AS total
    FROM orders o
    JOIN users u ON u.id = o.user_id
    JOIN order_items oi ON oi.order_id = o.id
    GROUP BY o.id
    ORDER BY o.id DESC
");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zamówienia (admin)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="index.php">&larr; Sklep</a>
        <a href="admin_dashboard.php">Panel admina</a>
    </div>
    <div class="right">
        Zalogowany jako: <strong><?= htmlspecialchars(current_user()['name']) ?></strong> (admin)
        <a href="logout.php">Wyloguj</a>
    </div>
</div>

<h1>Wszystkie zamówienia</h1>

<table class="table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Klient</th>
        <th>Data</th>
        <th>Suma</th>
        <th>Szczegóły</th>
    </tr>
    </thead>
    <tbody>
    <?php if (empty($orders)): ?>
        <tr>
            <td colspan="5">Brak zamówień.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= htmlspecialchars($o['user_name']) ?></td>
                <td><?= $o['created_at'] ?></td>
                <td><?= number_format($o['total'], 2, ',', ' ') ?> zł</td>
                <td><a href="order_details.php?id=<?= $o['id'] ?>">Zobacz</a></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

</body>
</html>
