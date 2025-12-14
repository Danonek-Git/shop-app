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

// jeśli koszyk pusty – prosto:
$productIds = array_keys($cart);
$products = [];
$total = 0;

if (!empty($productIds)) {
    // pobierz info o produktach
    $in  = str_repeat('?,', count($productIds) - 1) . '?';
    $stmt = $pdo->prepare("
        SELECT id, name, price, stock
        FROM products
        WHERE id IN ($in)
    ");
    $stmt->execute($productIds);
    $rows = $stmt->fetchAll();

    // mapuj po ID
    $byId = [];
    foreach ($rows as $row) {
        $byId[$row['id']] = $row;
    }

    foreach ($cart as $pid => $qty) {
        if (!isset($byId[$pid])) {
            continue; // produkt usunięty
        }
        $p = $byId[$pid];
        $lineTotal = $qty * $p['price'];
        $total += $lineTotal;

        $products[] = [
            'id'    => $p['id'],
            'name'  => $p['name'],
            'price' => $p['price'],
            'stock' => $p['stock'],
            'qty'   => $qty,
            'line_total' => $lineTotal,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Koszyk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="index.php">&larr; Sklep</a>
    </div>
    <div class="right">
        Zalogowany jako:
        <strong><?= htmlspecialchars($user['name']) ?></strong> (<?= is_admin() ? 'admin' : 'klient' ?>)
        <a href="logout.php">Wyloguj</a>
    </div>
</div>

<h1>Koszyk</h1>

<?php if (empty($products)): ?>
    <p>Koszyk jest pusty.</p>
<?php else: ?>
    <form action="cart_update.php" method="post">
        <table class="table">
            <thead>
            <tr>
                <th>Produkt</th>
                <th>Cena szt.</th>
                <th>Dostępne</th>
                <th>Ilość</th>
                <th>Suma</th>
                <th>Usuń</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= number_format($p['price'], 2, ',', ' ') ?> zł</td>
                    <td><?= (int)$p['stock'] ?></td>
                    <td>
                        <input type="number"
                               name="qty[<?= $p['id'] ?>]"
                               value="<?= $p['qty'] ?>"
                               min="0"
                               max="<?= (int)$p['stock'] ?>">
                    </td>
                    <td><?= number_format($p['line_total'], 2, ',', ' ') ?> zł</td>
                    <td>
                        <input type="checkbox" name="remove[]" value="<?= $p['id'] ?>">
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <p><strong>Łącznie: <?= number_format($total, 2, ',', ' ') ?> zł</strong></p>

        <button type="submit" class="btn">Zaktualizuj koszyk</button>
        <a href="cart_clear.php" class="btn" style="background:#dc3545;">Wyczyść koszyk</a>
        <a href="checkout.php" class="btn" style="background:#28a745;">Przejdź do zamówienia</a>
    </form>
<?php endif; ?>

</body>
</html>
