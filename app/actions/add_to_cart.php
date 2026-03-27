<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /elitewear/public/boutique');
}

$productId = (int) ($_POST['product_id'] ?? 0);
$quantity = max(1, (int) ($_POST['quantity'] ?? 1));

$product = get_product($productId);

if (!$product) {
    set_flash('Produit introuvable.');
    header('Location: /elitewear/public/boutique');
}

add_to_cart_session($product, $quantity);
set_flash('Produit ajouté au panier.');
header('Location: /elitewear/public/boutique');