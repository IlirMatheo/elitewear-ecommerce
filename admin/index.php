<?php
require_once __DIR__ . '/../app/functions.php';

$productCount = db()->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'] ?? 0;
$orderCount = db()->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'] ?? 0;
$userCount = db()->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'] ?? 0;

require_once __DIR__ . '/../app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Dashboard admin</h1>
    <p class="page-subtitle">Aperçu rapide de la boutique.</p>

    <div class="products-grid">
        <div class="admin-card">
            <h3>Produits</h3>
            <p style="font-size:2rem; font-weight:900;"><?= (int)$productCount ?></p>
        </div>
        <div class="admin-card">
            <h3>Commandes</h3>
            <p style="font-size:2rem; font-weight:900;"><?= (int)$orderCount ?></p>
        </div>
        <div class="admin-card">
            <h3>Utilisateurs</h3>
            <p style="font-size:2rem; font-weight:900;"><?= (int)$userCount ?></p>
        </div>
        <div class="admin-card">
            <h3>Gestion</h3>
            <a class="btn" href="<?= BASE_URL ?>admin/products.php">Voir les produits</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../app/partials/footer.php'; ?>