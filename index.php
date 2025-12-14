<?php
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
} else {
    require __DIR__ . '/db.php';
}

require 'auth.php';

$user = current_user();

// pobierz produkty z kategoriami
$stmt = $pdo->query("
    SELECT p.id, p.name, p.description, p.price, p.stock, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY c.name ASC, p.name ASC
");
$products = $stmt->fetchAll();

// pogrupuj po kategoriach
$grouped = [];
foreach ($products as $p) {
    $catName = $p['category_name'] ?? 'Inne';
    if ($catName === '') {
        $catName = 'Inne';
    }
    if (!isset($grouped[$catName])) {
        $grouped[$catName] = [];
    }
    $grouped[$catName][] = $p;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Mini sklep</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="left">
        <a href="index.php" class="logo">Mini sklep</a>
        <?php if (is_admin()): ?>
            <a href="admin_dashboard.php" class="top-link">Panel admina</a>
        <?php endif; ?>
    </div>
    <div class="right">
        <?php if (is_logged_in()): ?>
            <span class="user-label">
                Zalogowany jako: <strong><?= htmlspecialchars($user['name']) ?></strong>
                (<?= is_admin() ? 'admin' : 'klient' ?>)
            </span>
            <?php if (!is_admin()): ?>
                <a href="cart.php" class="top-link">Koszyk</a>
                <a href="my_orders.php" class="top-link">Moje zamówienia</a>
            <?php else: ?>
                <a href="admin_dashboard.php" class="top-link">Panel admina</a>
            <?php endif; ?>
            <a href="logout.php" class="top-link">Wyloguj</a>
        <?php else: ?>
            <a href="login.php" class="top-link">Logowanie</a>
            <a href="register.php" class="top-link">Rejestracja</a>
        <?php endif; ?>
    </div>
</div>

<div class="page-header">
    <h1 class="page-title">Produkty</h1>
    <div class="page-search">
        <input
            type="text"
            id="product-search"
            placeholder="Szukaj produktu, kategorii, opisu..."
        >
    </div>
</div>

<?php if (empty($grouped)): ?>
    <p>Brak produktów w sklepie.</p>
<?php else: ?>
    <?php foreach ($grouped as $categoryName => $items): ?>
        <section class="category-section">
            <h2 class="category-title"><?= htmlspecialchars($categoryName) ?></h2>

            <div class="product-grid">
                <?php foreach ($items as $p): ?>
                    <?php
                        $searchText = trim(
                            ($p['name'] ?? '') . ' ' .
                            ($categoryName ?? '') . ' ' .
                            ($p['description'] ?? '')
                        );
                    ?>
                    <div
                        class="product-card"
                        data-search="<?= htmlspecialchars($searchText) ?>"
                    >
                        <div class="product-card-main">
                            <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>

                            <div class="product-meta">
                                <?php if ($categoryName): ?>
                                    <div class="product-category">
                                        Kategoria: <?= htmlspecialchars($categoryName) ?>
                                    </div>
                                <?php endif; ?>

                                <div class="price">
                                    <?= number_format($p['price'], 2, ',', ' ') ?> zł
                                </div>

                                <?php if (is_logged_in() && !is_admin()): ?>
                                    <div class="stock">
                                        Dostępne: <?= (int)$p['stock'] ?> szt.
                                    </div>
                                <?php elseif (is_admin()): ?>
                                    <div class="stock">
                                        [ADMIN] Stan: <?= (int)$p['stock'] ?> szt.
                                    </div>
                                <?php else: ?>
                                    <div class="stock">
                                        Zaloguj się, aby zobaczyć dostępność.
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($p['description'])): ?>
                                <p class="product-desc">
                                    <?= nl2br(htmlspecialchars($p['description'])) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="product-card-actions">
                            <?php if (is_logged_in() && !is_admin()): ?>
                                <form action="cart_add.php" method="post" class="add-to-cart-form">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <label class="qty-label">
                                        Ilość:
                                        <input
                                            type="number"
                                            name="quantity"
                                            value="1"
                                            min="1"
                                            max="<?= max(1, (int)$p['stock']) ?>"
                                        >
                                    </label>
                                    <button
                                        type="submit"
                                        class="btn"
                                        <?= $p['stock'] <= 0 ? 'disabled' : '' ?>
                                    >
                                        <?= $p['stock'] <= 0 ? 'Brak w magazynie' : 'Dodaj do koszyka' ?>
                                    </button>
                                </form>
                            <?php elseif (!is_logged_in()): ?>
                                <small class="login-hint">
                                    Zaloguj się, aby dodać do koszyka.
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('product-search');
    if (!searchInput) return;

    searchInput.addEventListener('input', function () {
        const query = this.value.toLowerCase().trim();
        const cards = document.querySelectorAll('.product-card');

        cards.forEach(card => {
            const text = (card.dataset.search || '').toLowerCase();
            card.style.display = text.includes(query) ? '' : 'none';
        });

        const sections = document.querySelectorAll('.category-section');
        sections.forEach(section => {
            const visibleCards = section.querySelectorAll('.product-card')
                ? Array.from(section.querySelectorAll('.product-card'))
                      .filter(c => c.style.display !== 'none')
                : [];

            section.style.display = (query && visibleCards.length === 0) ? 'none' : '';
        });
    });
});
</script>

</body>
</html>
