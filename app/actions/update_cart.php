<?php


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /elitewear/public/boutique');
}

$productId = (int) ($_POST['product_id'] ?? 0);
$quantity = max(1, (int) ($_POST['quantity'] ?? 1));

update_cart_quantity($productId, $quantity);
set_flash('Quantité mise à jour.');
header('Location: /elitewear/public/boutique');