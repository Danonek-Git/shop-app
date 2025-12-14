<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_login();

$user = current_user();
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    die('Koszyk jest pusty.');
}

$productIds = array_keys($cart);
$products = [];
$total = 0;

$in  = str_repeat('?,', count($productIds) - 1) . '?';
$stmt = $pdo->prepare("
    SELECT id, name, price, stock
    FROM products
    WHERE id IN ($in)
");
$stmt->execute($productIds);
$rows = $stmt->fetchAll();

$byId = [];
foreach ($rows as $row) {
    $byId[$row['id']] = $row;
}

foreach ($cart as $pid => $qty) {
    if (!isset($byId[$pid])) {
        continue;
    }
    $p = $byId[$pid];
    if ($qty > $p['stock']) {
        die("Produkt {$p['name']} ma za mały stan magazynowy. Zaktualizuj koszyk.");
    }
    $lineTotal = $qty * $p['price'];
    $total += $lineTotal;

    $products[] = [
        'id'    => $p['id'],
        'name'  => $p['name'],
        'price' => $p['price'],
        'qty'   => $qty,
        'stock' => $p['stock'],
        'line_total' => $lineTotal,
    ];
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Potwierdzenie zamówienia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="cart.php">&larr; Koszyk</a>
    </div>
    <div class="right">
        Zalogowany jako: <strong><?= htmlspecialchars($user['name']) ?></strong>
        <a href="logout.php">Wyloguj</a>
    </div>
</div>

<h1>Potwierdzenie zamówienia</h1>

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
    <?php foreach ($products as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= $p['qty'] ?></td>
            <td><?= number_format($p['price'], 2, ',', ' ') ?> zł</td>
            <td><?= number_format($p['line_total'], 2, ',', ' ') ?> zł</td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<p><strong>Łącznie: <?= number_format($total, 2, ',', ' ') ?> zł</strong></p>

<form action="checkout_save.php" method="post">
    <button type="submit" class="btn" style="background:#28a745;">Złóż zamówienie</button>
</form>

</body>
</html>
