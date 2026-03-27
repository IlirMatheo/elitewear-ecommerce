<?php
require_once '../app/functions.php';
require_admin();

$categories = get_categories();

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
        redirect('admin/product_create.php');
    }

    $stmt = db()->prepare("
        INSERT INTO products
        (category_id, name, slug, brand, short_description, description, price, stock, image_url, is_featured)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        'isssssdisi',
        $categoryId,
        $name,
        $slug,
        $brand,
        $shortDescription,
        $description,
        $price,
        $stock,
        $imageUrl,
        $isFeatured
    );
    $stmt->execute();

    set_flash('Produit ajouté avec succès.', 'success');
    // Trouve la ligne de redirection après le succès de l'ajout
    // Et remplace-la par :
    header('Location: /elitewear/public/admin/gerer');
    exit;
}

require_once '../app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Ajouter un produit</h1>
    <p class="page-subtitle">Créer un nouveau produit dans la boutique.</p>

    <div class="form-card">
        <form class="form-grid" method="post" action="">
            <select class="input" name="category_id" required>
                <option value="">Choisir une catégorie</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>"><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <input class="input" type="text" name="name" placeholder="Nom du produit" required>
            <input class="input" type="text" name="slug" placeholder="Slug (ex: air-pulse-shadow)" required>
            <input class="input" type="text" name="brand" placeholder="Marque" required>
            <input class="input" type="text" name="short_description" placeholder="Description courte" required>
            <textarea class="input" name="description" rows="6" placeholder="Description complète" required></textarea>
            <input class="input" type="number" step="0.01" name="price" placeholder="Prix" required>
            <input class="input" type="number" name="stock" placeholder="Stock" required>
            <input class="input" type="text" name="image_url" placeholder="URL image" required>

            <label style="display:flex; align-items:center; gap:10px;">
                <input type="checkbox" name="is_featured" value="1">
                Produit mis en avant
            </label>

            <button class="btn" type="submit">Ajouter le produit</button>
        </form>
    </div>
</section>

<?php require_once '../app/partials/footer.php'; ?>