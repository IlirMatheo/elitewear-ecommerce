<?php
require_once '../app/functions.php';
require_admin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = get_product($id);
$categories = get_categories();

if (!$product) {
    set_flash('Produit introuvable.', 'error');
    redirect('admin/products.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $shortDescription = trim($_POST['short_description'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $stock = (int) ($_POST['stock'] ?? 0);
    $imageUrl = trim($_POST['image_url'] ?? '');
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;

    if (
        $categoryId <= 0 ||
        $name === '' ||
        $slug === '' ||
        $brand === '' ||
        $shortDescription === '' ||
        $description === '' ||
        $price <= 0 ||
        $imageUrl === ''
    ) {
        set_flash('Tous les champs obligatoires doivent être remplis.', 'error');
        header('Location: /elitewear/public/admin/modifier?id=' . $id);
        exit;
    }

    $stmt = db()->prepare("
        UPDATE products
        SET category_id = ?, name = ?, slug = ?, brand = ?, short_description = ?, description = ?, price = ?, stock = ?, image_url = ?, is_featured = ?
        WHERE id = ?
    ");
    $stmt->bind_param(
        'isssssdisii',
        $categoryId,
        $name,
        $slug,
        $brand,
        $shortDescription,
        $description,
        $price,
        $stock,
        $imageUrl,
        $isFeatured,
        $id
    );
    $stmt->execute();

    set_flash('Produit modifié avec succès.', 'success');
    header('Location: /elitewear/public/admin/gerer');
    exit;
}

require_once '../app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Modifier un produit</h1>
    <p class="page-subtitle">Mettre à jour les informations du produit.</p>

    <div class="form-card">
        <form class="form-grid" method="post" action="">
            <select class="input" name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (int) $product['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input class="input" type="text" name="name" value="<?= e($product['name']) ?>" required>
            <input class="input" type="text" name="slug" value="<?= e($product['slug']) ?>" required>
            <input class="input" type="text" name="brand" value="<?= e($product['brand']) ?>" required>
            <input class="input" type="text" name="short_description" value="<?= e($product['short_description']) ?>"
                required>
            <textarea class="input" name="description" rows="6" required><?= e($product['description']) ?></textarea>
            <input class="input" type="number" step="0.01" name="price" value="<?= e((string) $product['price']) ?>"
                required>
            <input class="input" type="number" name="stock" value="<?= (int) $product['stock'] ?>" required>
            <input class="input" type="text" name="image_url" value="<?= e($product['image_url']) ?>" required>

            <label style="display:flex; align-items:center; gap:10px;">
                <input type="checkbox" name="is_featured" value="1" <?= (int) $product['is_featured'] === 1 ? 'checked' : '' ?>>
                Produit mis en avant
            </label>

            <button class="btn" type="submit">Enregistrer les modifications</button>
        </form>
    </div>
</section>

<?php require_once '../app/partials/footer.php'; ?>