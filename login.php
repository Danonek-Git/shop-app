<?php
require 'auth.php';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="index.php">&larr; Sklep</a>
    </div>
</div>

<h1>Logowanie</h1>

<form action="login_check.php" method="post" class="form">
    <label>
        E-mail:
        <input type="email" name="email" required>
    </label>

    <label>
        Hasło:
        <input type="password" name="password" required>
    </label>

    <button type="submit" class="btn">Zaloguj</button>
</form>

</body>
</html>
