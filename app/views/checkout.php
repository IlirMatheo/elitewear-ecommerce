<?php
require_once __DIR__ . '/../app/functions.php';
require_login();

$cart = $_SESSION['cart'] ?? [];

if (!$cart) {
    set_flash('Ton panier est vide.');
    redirect('cart.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = current_user();
    $total = cart_total();
    $status = 'paid';

    $stmt = db()->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, ?)");
    $stmt->bind_param('ids', $user['id'], $total, $status);
    $stmt->execute();

    $orderId = db()->insert_id;

    $stmtItem = db()->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");

    foreach ($cart as $item) {
        $orderIdInt = (int) $orderId;
        $productId = (int) $item['id'];
        $quantity = (int) $item['quantity'];
        $price = (float) $item['price'];
        $stmtItem->bind_param('iiid', $orderIdInt, $productId, $quantity, $price);
        $stmtItem->execute();
    }

    $_SESSION['cart'] = [];
    set_flash('Commande validée avec succès.');
    redirect('index.php');
}

require_once __DIR__ . '/../app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Validation de commande</h1>
    <p class="page-subtitle">Commande simple de démonstration pour l’examen.</p>

    <div class="form-card">
        <h3>Résumé</h3>
        <p>Total à payer : <strong><?= number_format(cart_total(), 2, ',', ' ') ?> €</strong></p>
        <form method="post" action="">
            <button class="btn" type="submit">Confirmer la commande</button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/../app/partials/footer.php'; ?>