<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_admin();

$id = $_GET['id'] ?? null;
$category = null;
$isEdit = false;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $category = $stmt->fetch();
    if (!$category) {
        die('Kategoria nie istnieje.');
    }
    $isEdit = true;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Edytuj kategorię' : 'Dodaj kategorię' ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="admin_categories.php">&larr; Kategorie</a>
    </div>
    <div class="right">
        Zalogowany jako: <strong><?= htmlspecialchars(current_user()['name']) ?></strong> (admin)
        <a href="logout.php">Wyloguj</a>
    </div>
</div>

<h1><?= $isEdit ? 'Edytuj kategorię' : 'Dodaj kategorię' ?></h1>

<form action="admin_category_save.php" method="post" class="form">
    <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $category['id'] ?>">
    <?php endif; ?>

    <label>
        Nazwa kategorii:
        <input type="text" name="name" value="<?= $category ? htmlspecialchars($category['name']) : '' ?>" required>
    </label>

    <button type="submit" class="btn">
        <?= $isEdit ? 'Zapisz zmiany' : 'Dodaj kategorię' ?>
    </button>
</form>

</body>
</html>
