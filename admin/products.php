<?php
require_once __DIR__ . '/../app/functions.php';
require_admin();

$products = get_products();

require_once __DIR__ . '/../app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Produits</h1>

    <div class="admin-card">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Marque</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= (int) $product['id'] ?></td>
                        <td><?= e($product['name']) ?></td>
                        <td><?= e($product['brand']) ?></td>
                        <td><?= e($product['category_name']) ?></td>
                        <td><?= number_format((float) $product['price'], 2, ',', ' ') ?> €</td>
                        <td><?= (int) $product['stock'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../app/partials/footer.php'; ?>