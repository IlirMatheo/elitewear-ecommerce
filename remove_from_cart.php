<?php
require_once __DIR__ . '/app/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
remove_from_cart_session($id);
set_flash('Produit retiré du panier.');
redirect('cart.php');