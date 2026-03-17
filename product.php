<?php
require_once __DIR__ . '/app/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = get_product($id);

if (!$product) {
    set_flash('Produit introuvable.');
    redirect('shop.php');
}

$images = get_product_images($id);
require_once __DIR__ . '/app/partials/header.php';
?>

<section class="container">
    <div class="product-layout">
        <div>
            <div class="product-gallery-main">
                <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
            </div>

            <?php if ($images): ?>
                <div class="thumb-grid">
                    <?php foreach ($images as $image): ?>
                        <div class="thumb">
                            <img src="<?= e($image['image_url']) ?>" alt="">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <div class="product-meta"><?= e($product['category_name']) ?> • <?= e($product['brand']) ?></div>
            <h1 class="product-title"><?= e($product['name']) ?></h1>
            <div class="product-price"><?= number_format((float)$product['price'], 2, ',', ' ') ?> €</div>
            <p class="product-desc"><?= e($product['short_description']) ?></p>
            <p class="product-longdesc"><?= nl2br(e($product['description'])) ?></p>

            <form method="post" action="<?= BASE_URL ?>add_to_cart.php" style="margin-top:22px; display:grid; gap:12px; max-width:340px;">
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                <input class="input" type="number" name="quantity" min="1" value="1">
                <button class="btn" type="submit">Ajouter au panier</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/app/partials/footer.php'; ?>