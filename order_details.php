<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_login();

$user = current_user();

$id = $_GET['id'] ?? null;
if (!$id) {
    die('Brak ID zamówienia.');
}

// pobierz zamówienie
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id");
$stmt->execute(['id' => $id]);
$order = $stmt->fetch();

if (!$order) {
    die('Zamówienie nie istnieje.');
}

// tylko admin lub właściciel zamówienia
if (!is_admin() && $order['user_id'] != $user['id']) {
    http_response_code(403);
    die('Brak uprawnień do tego zamówienia.');
}

// pobierz pozycje
$stmt = $pdo->prepare("
    SELECT oi.quantity, oi.unit_price,
           p.name AS product_name
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    WHERE oi.order_id = :order_id
");
$stmt->execute(['order_id' => $id]);
$items = $stmt->fetchAll();

$total = 0;
foreach ($items as $item) {
    $total += $item['quantity'] * $item['unit_price'];
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zamówienie #<?= $order['id'] ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <?php if (is_admin()): ?>
            <a href="admin_orders.php">&larr; Zamówienia (admin)</a>
        <?php else: ?>
            <a href="my_orders.php">&larr; Moje zamówienia</a>
        <?php endif; ?>
    </div>
    <div class="right">
        Zalogowany jako: <strong><?= htmlspecialchars($user['name']) ?></strong>
        <a href="logout.php">Wyloguj</a>
    </div>
</div>

<h1>Zamówienie #<?= $order['id'] ?></h1>

<p><strong>Data:</strong> <?= $order['created_at'] ?></p>

<table class="table">
    <thead>
    <tr>
        <th>Produkt</th>
        <th>Ilość</th>
        <th>Cena szt.</th>
        <th>Suma</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['product_name']) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= number_format($item['unit_price'], 2, ',', ' ') ?> zł</td>
            <td><?= number_format($item['quantity'] * $item['unit_price'], 2, ',', ' ') ?> zł</td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<p><strong>Łącznie:</strong> <?= number_format($total, 2, ',', ' ') ?> zł</p>

</body>
</html>
