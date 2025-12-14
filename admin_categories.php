<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';
require_admin();

// pobierz kategorie
$stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel admina – kategorie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="index.php">&larr; Sklep</a>
        <a href="admin_dashboard.php">Panel admina</a>
    </div>
    <div class="right">
        Zalogowany jako: <strong><?= htmlspecialchars(current_user()['name']) ?></strong> (admin)
        <a href="logout.php">Wyloguj</a>
    </div>
</div>

<h1>Kategorie produktów</h1>

<p>
    <a href="admin_category_form.php" class="btn">Dodaj kategorię</a>
</p>

<table class="table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Nazwa</th>
        <th>Akcje</th>
    </tr>
    </thead>
    <tbody>
    <?php if (empty($categories)): ?>
        <tr>
            <td colspan="3">Brak kategorii.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= $cat['id'] ?></td>
                <td><?= htmlspecialchars($cat['name']) ?></td>
                <td>
                    <a href="admin_category_form.php?id=<?= $cat['id'] ?>">Edytuj</a>
                    |
                    <form action="admin_category_delete.php" method="post" style="display:inline;" onsubmit="return confirm('Na pewno usunąć kategorię?');">
                        <input type="hidden" name="id" value="<?= $cat['id'] ?>">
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
