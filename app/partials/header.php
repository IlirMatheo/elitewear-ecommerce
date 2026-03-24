<?php
$flash = get_flash();
$categories = get_categories();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>EliteWear</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <header class="site-header">
        <div class="container nav">
            <a class="logo" href="<?= BASE_URL ?>index.php">ELITEWEAR</a>

            <button class="menu-toggle" id="menuToggle">☰</button>

            <nav class="nav-links" id="navLinks">
                <a href="<?= BASE_URL ?>index.php">Accueil</a>

                <div class="nav-item-with-dropdown">
                    <a href="<?= BASE_URL ?>shop.php">Boutique</a>

                    <div class="nav-dropdown">
                        <div class="nav-dropdown-inner">
                            <div class="nav-dropdown-column">
                                <h4>Catégories</h4>
                                <a href="<?= BASE_URL ?>shop.php">Tous les produits</a>

                                <?php foreach ($categories as $category): ?>
                                    <a href="<?= BASE_URL ?>shop.php?category=<?= (int) $category['id'] ?>">
                                        <?= e($category['name']) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>

                            <div class="nav-dropdown-column">
                                <h4>Collections</h4>
                                <a href="<?= BASE_URL ?>shop.php?category=1">Sneakers</a>
                                <a href="<?= BASE_URL ?>shop.php?category=2">Vêtements</a>
                                <a href="<?= BASE_URL ?>shop.php?category=3">Montres</a>
                                <a href="<?= BASE_URL ?>shop.php?category=4">Accessoires</a>
                            </div>

                            <div class="nav-dropdown-column">
                                <h4>Explorer</h4>
                                <a href="<?= BASE_URL ?>shop.php">Nouveautés</a>
                                <a href="<?= BASE_URL ?>shop.php">Meilleures ventes</a>
                                <a href="<?= BASE_URL ?>shop.php">Sélection premium</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if (!is_admin_logged_in()): ?>
                    <a href="<?= BASE_URL ?>cart.php" class="nav-cart-link">
                        <span>Panier</span>
                        <span class="badge"><?= cart_count() ?></span>
                    </a>
                <?php endif; ?>

                <?php if (!is_admin_logged_in()): ?>
                    <a href="<?= BASE_URL ?>checkout.php">Checkout</a>
                <?php endif; ?>

                <?php if (is_logged_in() || is_admin_logged_in()): ?>
                    <a href="<?= BASE_URL ?>logout.php">Déconnexion</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>login.php">Connexion</a>
                    <a href="<?= BASE_URL ?>register.php">Inscription</a>
                <?php endif; ?>

                <?php if (is_admin_logged_in()): ?>
                    <a href="<?= BASE_URL ?>admin/index.php">Admin</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if ($flash): ?>
        <div class="container">
            <div class="flash <?=
                (($flash['type'] ?? 'success') === 'error') ? 'flash-error' : 'flash-success'
                ?>">
                <?= e($flash['message'] ?? '') ?>
            </div>
        </div>
    <?php endif; ?>