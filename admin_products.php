<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_admin();

// pobierz produkty z kategoriami
$stmt = $pdo->query("
    SELECT p.id, p.name, p.price, p.stock, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel admina – produkty</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="index.php">&larr; Sklep</a>
        <a href="admin_dashboard.php">Panel admina</a>
        <a href="admin_categories.php">Kategorie</a>
    </div>
    <div class="right">
        Zalogowany jako: <strong><?= htmlspecialchars(current_user()['name']) ?></strong> (admin)
        <a href="logout.php">Wyloguj</a>
    </div>
</div>

<h1>Produkty</h1>

<p>
    <a href="admin_product_form.php" class="btn">Dodaj produkt</a>
</p>

<table class="table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Nazwa</th>
        <th>Kategoria</th>
        <th>Cena</th>
        <th>Stan</th>
        <th>Akcje</th>
    </tr>
    </thead>
    <tbody>
    <?php if (empty($products)): ?>
        <tr>
            <td colspan="6">Brak produktów.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['category_name'] ?? 'Brak kategorii') ?></td>
                <td><?= number_format($p['price'], 2, ',', ' ') ?> zł</td>
                <td><?= (int)$p['stock'] ?></td>
                <td>
                    <a href="admin_product_form.php?id=<?= $p['id'] ?>">Edytuj</a>
                    |
                    <form action="admin_product_delete.php" method="post" style="display:inline;" onsubmit="return confirm('Na pewno usunąć produkt?');">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button type="submit" class="btn" style="background:#dc3545;">Usuń</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

</body>
</html>
