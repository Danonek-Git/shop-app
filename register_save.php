<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    die('Wszystkie pola są wymagane.');
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);
if ($stmt->fetch()) {
    die('Użytkownik z takim e-mailem już istnieje.');
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
    INSERT INTO users (name, email, password_hash)
    VALUES (:name, :email, :password_hash)
");

$stmt->execute([
    'name'          => $name,
    'email'         => $email,
    'password_hash' => $password_hash,
]);

$user_id = $pdo->lastInsertId();

$_SESSION['user'] = [
    'id'       => $user_id,
    'name'     => $name,
    'email'    => $email,
    'is_admin' => 0,
];

header('Location: index.php');
exit;
