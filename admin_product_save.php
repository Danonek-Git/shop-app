<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_admin();

$id          = $_POST['id'] ?? null;
$name        = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$price       = $_POST['price'] ?? null;
$stock       = $_POST['stock'] ?? null;
$category_id = $_POST['category_id'] ?? null;

if ($name === '' || $price === null || $stock === null) {
    die('Nazwa, cena i stan magazynowy są wymagane.');
}

if ($category_id === '') {
    $category_id = null;
}

if ($id) {
    // update
    $stmt = $pdo->prepare("
        UPDATE products
        SET name = :name,
            description = :description,
            price = :price,
            stock = :stock,
            category_id = :category_id
        WHERE id = :id
    ");
    $stmt->execute([
        'id'          => $id,
        'name'        => $name,
        'description' => $description,
        'price'       => $price,
        'stock'       => $stock,
        'category_id' => $category_id,
    ]);
} else {
    // insert
    $stmt = $pdo->prepare("
        INSERT INTO products (name, description, price, stock, category_id)
        VALUES (:name, :description, :price, :stock, :category_id)
    ");
    $stmt->execute([
        'name'        => $name,
        'description' => $description,
        'price'       => $price,
        'stock'       => $stock,
        'category_id' => $category_id,
    ]);
}

header('Location: admin_products.php');
exit;
