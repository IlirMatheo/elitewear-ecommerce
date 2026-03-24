<?php
require_once __DIR__ . '/app/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('shop.php');
}

$productId = (int) ($_POST['product_id'] ?? 0);
$quantity = max(1, (int) ($_POST['quantity'] ?? 1));

$product = get_product($productId);

if (!$product) {
    set_flash('Produit introuvable.');
    redirect('shop.php');
}

add_to_cart_session($product, $quantity);
set_flash('Produit ajouté au panier.');
redirect('shop.php');