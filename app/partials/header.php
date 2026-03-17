<?php
require_once __DIR__ . '/../functions.php';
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
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <a class="logo" href="<?= BASE_URL ?>index.php">ELITEWEAR</a>

        <button class="menu-toggle" id="menuToggle">☰</button>

        <nav class="nav-links" id="navLinks">
            <a href="<?= BASE_URL ?>index.php">Accueil</a>
            <a href="<?= BASE_URL ?>shop.php">Boutique</a>
            <a href="<?= BASE_URL ?>cart.php">Panier <span class="badge"><?= cart_count() ?></span></a>

            <?php if (is_logged_in()): ?>
                <a href="<?= BASE_URL ?>checkout.php">Commander</a>
                <a href="<?= BASE_URL ?>logout.php">Déconnexion</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>login.php">Connexion</a>
                <a href="<?= BASE_URL ?>register.php">Inscription</a>
            <?php endif; ?>

            <a href="<?= BASE_URL ?>admin/index.php">Admin</a>
        </nav>
    </div>
</header>

<?php if ($flash): ?>
    <div class="container">
        <div class="flash"><?= e($flash) ?></div>
    </div>
<?php endif; ?>