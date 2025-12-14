<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    die('Podaj e-mail i hasło.');
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    die('Nieprawidłowy e-mail lub hasło.');
}

$_SESSION['user'] = [
    'id'       => $user['id'],
    'name'     => $user['name'],
    'email'    => $user['email'],
    'is_admin' => $user['is_admin'],
];

header('Location: index.php');
exit;
