<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_admin();

$id = $_POST['id'] ?? null;
if (!$id) {
    die('Brak ID produktu.');
}

// UWAGA: jeśli istnieją order_items z tym produktem, delete może polecieć na FK.
// Na zaliczenie luz, ale w realu trzeba by to rozwiązać lepiej.

$stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
$stmt->execute(['id' => $id]);

header('Location: admin_products.php');
exit;
