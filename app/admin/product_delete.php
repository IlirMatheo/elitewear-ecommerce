<?php
require_once '../app/functions.php';
require_admin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $db = db();

    // 1. Vérification dans les PANIERS (cart_items)
    $check_cart = $db->prepare("SELECT COUNT(*) FROM cart_items WHERE product_id = ?");
    $check_cart->bind_param('i', $id);
    $check_cart->execute();
    $check_cart->bind_result($count_cart);
    $check_cart->fetch();
    $check_cart->close();

    // 2. Vérification dans les COMMANDES (order_items) - Très important pour la comptabilité !
    $check_order = $db->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = ?");
    $check_order->bind_param('i', $id);
    $check_order->execute();
    $check_order->bind_result($count_order);
    $check_order->fetch();
    $check_order->close();

    if ($count_cart > 0) {
        set_flash("Impossible de supprimer : ce produit est actuellement dans le panier d'un client.", 'error');
    } elseif ($count_order > 0) {
        set_flash("Impossible de supprimer : ce produit est lié à des commandes passées. Désactivez-le plutôt.", 'error');
    } else {
        // 3. Si aucune liaison n'est trouvée, on supprime
        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            set_flash('Produit supprimé avec succès.', 'success');
        } else {
            set_flash('Erreur lors de la suppression.', 'error');
        }
        $stmt->close();
    }
} else {
    set_flash('Produit introuvable.', 'error');
}
// Au lieu de redirect('admin/products.php');
header('Location: /elitewear/public/admin/gerer');
exit;