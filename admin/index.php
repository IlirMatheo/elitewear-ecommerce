<?php
require_once __DIR__ . '/../app/functions.php';
require_admin();

$productCount = db()->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'] ?? 0;
$orderCount = db()->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'] ?? 0;
$userCount = db()->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'] ?? 0;

require_once __DIR__ . '/../app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Dashboard Admin</h1>
    <p class="page-subtitle">Aperçu rapide de la boutique EliteWear.</p>

    <div class="products-grid">
        <div class="admin-card">
            <h3>Produits</h3>
            <p style="font-size:2rem; font-weight:900; margin:10px 0;"><?= (int) $productCount ?></p>
            <p style="color:#6f6f6f;">Nombre total de produits disponibles.</p>
        </div>

        <div class="admin-card">
            <h3>Commandes</h3>
            <p style="font-size:2rem; font-weight:900; margin:10px 0;"><?= (int) $orderCount ?></p>
            <p style="color:#6f6f6f;">Nombre total de commandes enregistrées.</p>
        </div>

        <div class="admin-card">
            <h3>Utilisateurs</h3>
            <p style="font-size:2rem; font-weight:900; margin:10px 0;"><?= (int) $userCount ?></p>
            <p style="color:#6f6f6f;">Nombre total de comptes clients créés.</p>
        </div>

        <div class="admin-card">
            <h3>Gestion</h3>
            <p style="color:#6f6f6f; margin-bottom:18px;">Gérer les produits de la boutique.</p>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a class="btn" href="<?= BASE_URL ?>admin/products.php">Voir les produits</a>
                <a class="btn btn-outline" href="<?= BASE_URL ?>admin/product_create.php">Ajouter un produit</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../app/partials/footer.php'; ?>