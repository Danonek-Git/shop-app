<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_admin();

$id   = $_POST['id'] ?? null;
$name = trim($_POST['name'] ?? '');

if ($name === '') {
    die('Nazwa kategorii jest wymagana.');
}

if ($id) {
    // update
    $stmt = $pdo->prepare("UPDATE categories SET name = :name WHERE id = :id");
    $stmt->execute([
        'name' => $name,
        'id'   => $id,
    ]);
} else {
    // insert
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (:name)");
    $stmt->execute(['name' => $name]);
}

header('Location: admin_categories.php');
exit;
