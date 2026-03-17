<?php
require_once __DIR__ . '/app/functions.php';
$featured = get_featured_products(8);
require_once __DIR__ . '/app/partials/header.php';
?>

<section class="container hero">
    <div class="hero-content">
        <h1>Style premium.<br>Énergie urbaine.</h1>
        <p>
            EliteWear est une boutique e-commerce haut de gamme spécialisée dans les vêtements premium,
            sneakers iconiques, montres élégantes et accessoires sélectionnés avec soin.
        </p>
        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <a class="btn" href="<?= BASE_URL ?>shop.php">Découvrir la boutique</a>
            <a class="btn btn-outline" href="<?= BASE_URL ?>register.php">Créer un compte</a>
        </div>
    </div>

    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1200&q=80" alt="Sneakers premium">
    </div>
</section>

<section class="container">
    <div class="section-head">
        <div>
            <h2>Produits mis en avant</h2>
            <p>Une sélection premium avec une identité visuelle forte, dans un style moderne inspiré des grandes marques.</p>
        </div>
        <a class="btn btn-outline" href="<?= BASE_URL ?>shop.php">Tout voir</a>
    </div>

    <div class="products-grid">
        <?php foreach ($featured as $product): ?>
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
</section>

<?php require_once __DIR__ . '/app/partials/footer.php'; ?>