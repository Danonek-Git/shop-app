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

// pobierz produkty
$productIds = array_keys($cart);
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

// walidacja stocku
foreach ($cart as $pid => $qty) {
    if (!isset($byId[$pid])) {
        die("Produkt z ID $pid nie istnieje.");
    }
    $p = $byId[$pid];
    if ($qty > $p['stock']) {
        die("Za mało sztuk produktu {$p['name']} w magazynie. Zaktualizuj koszyk.");
    }
}

try {
    $pdo->beginTransaction();

    // utwórz zamówienie
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id)
        VALUES (:user_id)
    ");
    $stmt->execute(['user_id' => $user['id']]);
    $orderId = $pdo->lastInsertId();

    // wstaw pozycje i zmniejsz stock
    $insertItem = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, unit_price)
        VALUES (:order_id, :product_id, :quantity, :unit_price)
    ");

    $updateStock = $pdo->prepare("
        UPDATE products
        SET stock = stock - :qty
        WHERE id = :id
    ");

    foreach ($cart as $pid => $qty) {
        $p = $byId[$pid];
        $insertItem->execute([
            'order_id'   => $orderId,
            'product_id' => $pid,
            'quantity'   => $qty,
            'unit_price' => $p['price'],
        ]);

        $updateStock->execute([
            'qty' => $qty,
            'id'  => $pid,
        ]);
    }

    $pdo->commit();

    // wyczyść koszyk
    unset($_SESSION['cart']);

} catch (\Throwable $e) {
    $pdo->rollBack();
    die('Błąd podczas składania zamówienia: ' . $e->getMessage());
}

header('Location: my_orders.php');
exit;
