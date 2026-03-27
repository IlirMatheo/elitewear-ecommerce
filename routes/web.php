<?php
// routes/web.php

return [
    '/' => 'views/landing.php',
    '/boutique' => 'views/shop.php',
    '/panier' => 'views/cart.php',
    '/produit' => 'views/product.php',
    '/connexion' => 'views/login.php',
    '/inscription' => 'views/register.php',
    '/deconnexion' => 'auth/logout.php', // Chemin relatif à partir du dossier /app/
    '/panier/ajouter' => 'actions/add_to_cart.php',
    '/panier/retirer' => 'actions/remove_from_cart.php',
    '/panier/update' => 'actions/update_cart.php',
    '/gestion/admin' => 'admin/index.php',
    '/admin/ajouter' => 'admin/product_create.php',
    '/admin/gerer' => 'admin/products.php',
    '/admin/modifier' => 'admin/product_edit.php',
    '/admin/delete' => 'admin/product_delete.php'
    // ... tes autres routes
];

