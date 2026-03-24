<?php
require_once __DIR__ . '/../app/functions.php';
require_admin();

$products = get_products();
require_once __DIR__ . '/../app/partials/header.php';
?>

<section class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
        <div>
            <h1 class="page-title">Produits</h1>
            <p class="page-subtitle">Liste des produits de la boutique.</p>
        </div>

        <a class="btn" href="<?= BASE_URL ?>admin/product_create.php">Ajouter un produit</a>
    </div>

    <div class="admin-card">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Marque</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= (int) $product['id'] ?></td>
                        <td>
                            <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>"
                                style="width:70px; height:70px; object-fit:cover; border-radius:12px;">
                        </td>
                        <td><?= e($product['name']) ?></td>
                        <td><?= e($product['brand']) ?></td>
                        <td><?= e($product['category_name']) ?></td>
                        <td><?= number_format((float) $product['price'], 2, ',', ' ') ?> €</td>
                        <td><?= (int) $product['stock'] ?></td>
                        <td>
                            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                <a class="btn btn-outline"
                                    href="<?= BASE_URL ?>admin/product_edit.php?id=<?= (int) $product['id'] ?>">Modifier</a>
                                <a class="btn" href="<?= BASE_URL ?>admin/product_delete.php?id=<?= (int) $product['id'] ?>"
                                    onclick="return confirm('Supprimer ce produit ?');">
                                    Supprimer
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../app/partials/footer.php'; ?>