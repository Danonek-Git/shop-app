<?php
require 'auth.php';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Rejestracja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="index.php">&larr; Sklep</a>
    </div>
</div>

<h1>Rejestracja</h1>

<form action="register_save.php" method="post" class="form">
    <label>
        Imię i nazwisko:
        <input type="text" name="name" required>
    </label>

    <label>
        E-mail:
        <input type="email" name="email" required>
    </label>

    <label>
        Hasło:
        <input type="password" name="password" required>
    </label>

    <button type="submit" class="btn">Zarejestruj</button>
</form>

</body>
</html>
