<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_admin();

$id = $_GET['id'] ?? null;
$product = null;
$isEdit = false;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $product = $stmt->fetch();
    if (!$product) {
        die('Produkt nie istnieje.');
    }
    $isEdit = true;
}

// kategorie do selecta
$stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Edytuj produkt' : 'Dodaj produkt' ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="admin_products.php">&larr; Produkty</a>
    </div>
    <div class="right">
        Zalogowany jako: <strong><?= htmlspecialchars(current_user()['name']) ?></strong> (admin)
        <a href="logout.php">Wyloguj</a>
    </div>
</div>

<h1><?= $isEdit ? 'Edytuj produkt' : 'Dodaj produkt' ?></h1>

<form action="admin_product_save.php" method="post" class="form">
    <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <?php endif; ?>

    <label>
        Nazwa:
        <input type="text" name="name" value="<?= $product ? htmlspecialchars($product['name']) : '' ?>" required>
    </label>

    <label>
        Opis:
        <textarea name="description" rows="4"><?= $product ? htmlspecialchars($product['description']) : '' ?></textarea>
    </label>

    <label>
        Cena (zł):
        <input type="number" name="price" step="0.01" min="0" value="<?= $product ? $product['price'] : '0.00' ?>" required>
    </label>

    <label>
        Stan magazynowy:
        <input type="number" name="stock" min="0" value="<?= $product ? (int)$product['stock'] : 0 ?>" required>
    </label>

    <label>
        Kategoria:
        <select name="category_id">
            <option value="">-- brak --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $product && $product['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <button type="submit" class="btn">
        <?= $isEdit ? 'Zapisz zmiany' : 'Dodaj produkt' ?>
    </button>
</form>

</body>
</html>
