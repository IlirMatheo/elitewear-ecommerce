<?php
require_once __DIR__ . '/app/functions.php';

$categoryId = isset($_GET['category']) && $_GET['category'] !== '' ? (int)$_GET['category'] : null;
$search = trim($_GET['search'] ?? '');

$products = get_products($categoryId, $search);
$categories = get_categories();

require_once __DIR__ . '/app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Boutique</h1>
    <p class="page-subtitle">Explore la collection EliteWear : vêtements premium, sneakers, montres et accessoires.</p>

    <form class="filters" method="get" action="">
        <input class="input" type="text" name="search" placeholder="Rechercher un produit, une marque..." value="<?= e($search) ?>">

        <select name="category">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int)$category['id'] ?>" <?= $categoryId === (int)$category['id'] ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button class="btn" type="submit">Filtrer</button>
    </form>

    <?php if (!$products): ?>
        <div class="empty-state">Aucun produit trouvé.</div>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <article class="card">
                    <a class="card-image" href="<?= BASE_URL ?>product.php?id=<?= (int)$product['id'] ?>">
                        <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
                    </a>
                    <div class="card-body">
                        <div class="card-meta"><?= e($product['category_name']) ?> • <?= e($product['brand']) ?></div>
                        <h3 class="card-title"><?= e($product['name']) ?></h3>
                        <p class="card-desc"><?= e($product['short_description']) ?></p>
                        <div class="price-row">
                            <span class="price"><?= number_format((float)$product['price'], 2, ',', ' ') ?> €</span>
                            <a class="btn" href="<?= BASE_URL ?>product.php?id=<?= (int)$product['id'] ?>">Voir</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/app/partials/footer.php'; ?>