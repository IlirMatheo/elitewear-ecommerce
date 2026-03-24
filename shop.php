<?php
require_once __DIR__ . '/app/functions.php';

$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = trim($_GET['search'] ?? '');

$selectedCategories = [];
if ($categoryId > 0) {
    $selectedCategories[] = $categoryId;
}

$products = get_products($selectedCategories, $search);
$categories = get_categories();

require_once __DIR__ . '/app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Boutique</h1>
    <p class="page-subtitle">Explore la collection EliteWear : vêtements premium, sneakers, montres et accessoires.</p>

    <div class="shop-categories-bar">
        <a class="shop-category-link <?= $categoryId === 0 ? 'active' : '' ?>" href="<?= BASE_URL ?>shop.php">Tous</a>

        <?php foreach ($categories as $category): ?>
            <a
                class="shop-category-link <?= $categoryId === (int)$category['id'] ? 'active' : '' ?>"
                href="<?= BASE_URL ?>shop.php?category=<?= (int)$category['id'] ?>"
            >
                <?= e($category['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <form class="filters" method="get" action="">
        <?php if ($categoryId > 0): ?>
            <input type="hidden" name="category" value="<?= $categoryId ?>">
        <?php endif; ?>

        <input
            class="input"
            type="text"
            name="search"
            placeholder="Rechercher un produit, une marque..."
            value="<?= e($search) ?>"
        >

        <div></div>

        <button class="btn" type="submit">Filtrer</button>
    </form>

    <?php if (!$products): ?>
        <div class="empty-state">Aucun produit trouvé.</div>
    <?php else: ?>
        <div class="products-grid products-grid-compact">
            <?php foreach ($products as $product): ?>
                <article class="card card-compact">
                    <a class="card-image card-image-compact" href="<?= BASE_URL ?>product.php?id=<?= (int)$product['id'] ?>">
                        <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
                    </a>

                    <div class="card-body card-body-compact">
                        <div class="card-meta"><?= e($product['category_name']) ?> • <?= e($product['brand']) ?></div>
                        <h3 class="card-title"><?= e($product['name']) ?></h3>
                        <p class="card-desc"><?= e($product['short_description']) ?></p>

                        <div class="price-row price-row-compact">
                            <span class="price"><?= number_format((float)$product['price'], 2, ',', ' ') ?> €</span>
                            <a class="product-link" href="<?= BASE_URL ?>product.php?id=<?= (int)$product['id'] ?>">Voir le produit</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/app/partials/footer.php'; ?>