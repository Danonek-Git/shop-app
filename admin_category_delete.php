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
    die('Brak ID kategorii.');
}


$stmt = $pdo->prepare("DELETE FROM categories WHERE id = :id");
$stmt->execute(['id' => $id]);

header('Location: admin_categories.php');
exit;
