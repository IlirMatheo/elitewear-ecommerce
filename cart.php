<?php
require_once __DIR__ . '/app/functions.php';
$cart = $_SESSION['cart'] ?? [];
require_once __DIR__ . '/app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Panier</h1>
    <p class="page-subtitle">Vérifie tes articles avant de passer commande.</p>

    <div class="cart-card">
        <?php if (!$cart): ?>
            <div class="empty-state">
                Ton panier est vide.<br><br>
                <a class="btn" href="<?= BASE_URL ?>shop.php">Retour à la boutique</a>
            </div>
        <?php else: ?>
            <?php foreach ($cart as $item): ?>
                <div class="cart-item">
                    <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['name']) ?>">

                    <div>
                        <h3 style="margin:0 0 6px;"><?= e($item['name']) ?></h3>
                        <div style="color:#6f6f6f;">Prix unitaire : <?= number_format((float)$item['price'], 2, ',', ' ') ?> €</div>
                    </div>

                    <form class="cart-qty-form" method="post" action="<?= BASE_URL ?>update_cart.php">
                        <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                        <input class="input cart-qty-input" type="number" name="quantity" min="1" value="<?= (int)$item['quantity'] ?>">
                        <button class="btn btn-outline" type="submit">Mettre à jour</button>
                    </form>

                    <div>
                        <a class="btn btn-outline" href="<?= BASE_URL ?>remove_from_cart.php?id=<?= (int)$item['id'] ?>">Supprimer</a>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="cart-total-box">
                <div class="total-panel">
                    <h3>Total</h3>
                    <p style="font-size:1.5rem; font-weight:900;"><?= number_format(cart_total(), 2, ',', ' ') ?> €</p>
                    <a class="btn" href="<?= BASE_URL ?>checkout.php">Passer commande</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/app/partials/footer.php'; ?>