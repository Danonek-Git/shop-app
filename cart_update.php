<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_login();

$cart = $_SESSION['cart'] ?? [];
$qty   = $_POST['qty'] ?? [];
$remove = $_POST['remove'] ?? [];

if (!is_array($cart)) $cart = [];
if (!is_array($qty)) $qty = [];
if (!is_array($remove)) $remove = [];

// usuń zaznaczone
foreach ($remove as $pid) {
    unset($cart[$pid]);
}

// zaktualizuj ilości
foreach ($qty as $pid => $q) {
    $q = (int)$q;
    if ($q <= 0) {
        unset($cart[$pid]);
    } else {
        // sprawdź stock
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = :id");
        $stmt->execute(['id' => $pid]);
        $row = $stmt->fetch();
        if (!$row) {
            unset($cart[$pid]);
            continue;
        }
        if ($q > $row['stock']) {
            $q = $row['stock']; // przycinamy do stocku
        }
        $cart[$pid] = $q;
    }
}

$_SESSION['cart'] = $cart;

header('Location: cart.php');
exit;
