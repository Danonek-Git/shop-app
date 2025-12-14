<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_login(); // tylko zalogowany klient

$user = current_user();

// dane z formularza
$product_id = $_POST['product_id'] ?? null;
$quantity   = $_POST['quantity'] ?? null;

if (!$product_id || !$quantity) {
    die('Brak danych produktu.');
}

$quantity = (int)$quantity;
if ($quantity <= 0) {
    die('Ilość musi być większa niż 0.');
}

// pobierz produkt
$stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id = :id");
$stmt->execute(['id' => $product_id]);
$product = $stmt->fetch();

if (!$product) {
    die('Produkt nie istnieje.');
}

if ($product['stock'] <= 0) {
    die('Produkt jest niedostępny.');
}

// zainicjalizuj koszyk, jeśli nie istnieje
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// obecna ilość w koszyku
$currentQty = $_SESSION['cart'][$product_id] ?? 0;
$newQty = $currentQty + $quantity;

// nie pozwól przekroczyć stocku
if ($newQty > $product['stock']) {
    die("Nie możesz dodać więcej niż dostępny stan magazynowy ({$product['stock']} sztuk).");
}

// zapisz do koszyka
$_SESSION['cart'][$product_id] = $newQty;

// po dodaniu wracamy do sklepu lub do koszyka – ja proponuję do koszyka:
header('Location: cart.php');
exit;
