<?php
$flash = get_flash();
$categories = get_categories();
// On définit une base propre pour les liens si elle n'existe pas déjà
$url_base = "/elitewear/public";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>EliteWear</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= $url_base ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <header class="site-header">
        <div class="container nav">
            <a class="logo" href="<?= $url_base ?>/">ELITEWEAR</a>

            <button class="menu-toggle" id="menuToggle">☰</button>

            <nav class="nav-links" id="navLinks">
                <a href="<?= $url_base ?>/">Accueil</a>

                <div class="nav-item-with-dropdown">
                    <a href="<?= $url_base ?>/boutique">Boutique</a>

                    <div class="nav-dropdown">
                        <div class="nav-dropdown-inner">
                            <div class="nav-dropdown-column">
                                <h4>Catégories</h4>
                                <a href="<?= $url_base ?>/boutique">Tous les produits</a>

                                <?php foreach ($categories as $category): ?>
                                    <a href="<?= $url_base ?>/boutique?category=<?= (int) $category['id'] ?>">
                                        <?= e($category['name']) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>

                            <div class="nav-dropdown-column">
                                <h4>Collections</h4>
                                <a href="<?= $url_base ?>/boutique?category=1">Sneakers</a>
                                <a href="<?= $url_base ?>/boutique?category=2">Vêtements</a>
                                <a href="<?= $url_base ?>/boutique?category=3">Montres</a>
                                <a href="<?= $url_base ?>/boutique?category=4">Accessoires</a>
                            </div>

                            <div class="nav-dropdown-column">
                                <h4>Explorer</h4>
                                <a href="<?= $url_base ?>/boutique">Nouveautés</a>
                                <a href="<?= $url_base ?>/boutique">Meilleures ventes</a>
                                <a href="<?= $url_base ?>/boutique">Sélection premium</a>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!is_admin_logged_in()): ?>
                    <a href="<?= $url_base ?>/panier" class="nav-cart-link">
                        <span>Panier</span>
                        <span class="badge"><?= cart_count() ?></span>
                    </a>
                <?php endif; ?>

                <?php if (!is_admin_logged_in() && cart_count() > 0): ?>
                    <a href="<?= $url_base ?>/panier">Checkout</a>
                <?php endif; ?>

                <?php if (is_logged_in() || is_admin_logged_in()): ?>
                    <a href="<?= $url_base ?>/deconnexion">Déconnexion</a>
                <?php else: ?>
                    <a href="<?= $url_base ?>/connexion">Connexion</a>
                    <a href="<?= $url_base ?>/inscription">Inscription</a>
                <?php endif; ?>

                <?php if (is_admin_logged_in()): ?>
                    <a href="<?= $url_base ?>/gestion/admin">Admin</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if ($flash): ?>
        <div class="container">
            <div class="flash <?= (($flash['type'] ?? 'success') === 'error') ? 'flash-error' : 'flash-success' ?>">
                <?= e($flash['message'] ?? '') ?>
            </div>
        </div>
    <?php endif; ?>