<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_login();

$user = current_user();

// pobierz zamówienia tego usera
$stmt = $pdo->prepare("
    SELECT o.id, o.created_at,
           SUM(oi.quantity * oi.unit_price) AS total
    FROM orders o
    JOIN order_items oi ON oi.order_id = o.id
    WHERE o.user_id = :user_id
    GROUP BY o.id
    ORDER BY o.id DESC
");
$stmt->execute(['user_id' => $user['id']]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Moje zamówienia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="index.php">&larr; Sklep</a>
    </div>
    <div class="right">
        Zalogowany jako: <strong><?= htmlspecialchars($user['name']) ?></strong>
        <a href="logout.php">Wyloguj</a>
    </div>
</div>

<h1>Moje zamówienia</h1>

<table class="table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Data</th>
        <th>Suma</th>
        <th>Szczegóły</th>
    </tr>
    </thead>
    <tbody>
    <?php if (empty($orders)): ?>
        <tr>
            <td colspan="4">Nie masz jeszcze zamówień.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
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
