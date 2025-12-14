<?php
require 'auth.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel admina</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="index.php">&larr; Sklep</a>
    </div>
    <div class="right">
        Zalogowany jako: <strong><?= htmlspecialchars(current_user()['name']) ?></strong> (admin)
        <a href="logout.php">Wyloguj</a>
    </div>
</div>

<h1>Panel admina</h1>

<ul>
    <li><a href="admin_products.php">Produkty</a></li>
    <li><a href="admin_categories.php">Kategorie</a></li>
    <li><a href="admin_orders.php">Zamówienia</a></li>
</ul>

</body>
</html>
