<?php
require_once __DIR__ . '/app/functions.php';

$featuredProducts = get_featured_products(8);

require_once __DIR__ . '/app/partials/header.php';
?>

<section class="container">
    <div class="hero">
        <div class="hero-content">
            <h1>EliteWear</h1>
            <p>
                Découvrez notre sélection premium de sneakers, vêtements,
                montres et accessoires haut de gamme.
            </p>

            <a href="<?= BASE_URL ?>shop.php" class="btn">
                Découvrir la boutique
            </a>
        </div>

        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1200&q=80"
                alt="Sneakers premium">
        </div>
    </div>

    <div class="section-head">
        <h2>Nouveautés</h2>
        <p>Les derniers produits ajoutés</p>
    </div>

    <?php if (empty($featuredProducts)): ?>
        <p>Aucun produit disponible.</p>
    <?php else: ?>
        <div class="products-grid products-grid-compact">
            <?php foreach ($featuredProducts as $product): ?>
                <a href="<?= BASE_URL ?>product.php?id=<?= (int) $product['id'] ?>" class="card card-compact">
                    <div class="card-image card-image-compact">
                        <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
                    </div>

                    <div class="card-body card-body-compact">
                        <div class="card-meta">
                            <?= e($product['category_name'] ?? '') ?>
                        </div>

                        <h3 class="card-title">
                            <?= e($product['name']) ?>
                        </h3>

                        <div class="price-row price-row-compact">
                            <span class="price">
                                <?= number_format((float) $product['price'], 2, ',', ' ') ?> €
                            </span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/app/partials/footer.php'; ?>