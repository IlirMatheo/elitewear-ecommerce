<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . BASE_URL . ltrim($path, '/'));
    exit;
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function cart_count(): int {
    if (empty($_SESSION['cart'])) {
        return 0;
    }

    return array_sum(array_column($_SESSION['cart'], 'quantity'));
}

function cart_total(): float {
    if (empty($_SESSION['cart'])) {
        return 0;
    }

    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += ((float)$item['price']) * ((int)$item['quantity']);
    }

    return $total;
}

function get_categories(): array {
    $result = db()->query("SELECT id, name, slug FROM categories ORDER BY name ASC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_featured_products(int $limit = 8): array {
    $limit = max(1, (int)$limit);
    $sql = "SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.is_featured = 1
            ORDER BY p.id DESC
            LIMIT $limit";
    $result = db()->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_products(?int $categoryId = null, string $search = ''): array {
    $mysqli = db();

    $sql = "SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE 1=1";

    if ($categoryId) {
        $sql .= " AND p.category_id = " . (int)$categoryId;
    }

    if ($search !== '') {
        $safe = $mysqli->real_escape_string($search);
        $sql .= " AND (p.name LIKE '%$safe%' OR p.short_description LIKE '%$safe%' OR p.brand LIKE '%$safe%')";
    }

    $sql .= " ORDER BY p.id DESC";

    $result = $mysqli->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_product(int $id): ?array {
    $stmt = db()->prepare("
        SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.id = ?
        LIMIT 1
    ");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    return $product ?: null;
}

function get_product_images(int $productId): array {
    $stmt = db()->prepare("SELECT image_url FROM product_images WHERE product_id = ? ORDER BY id ASC");
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function add_to_cart_session(array $product, int $quantity = 1): void {
    $quantity = max(1, $quantity);

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $id = (int)$product['id'];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += $quantity;
        return;
    }

    $_SESSION['cart'][$id] = [
        'id' => $id,
        'name' => $product['name'],
        'price' => (float)$product['price'],
        'image_url' => $product['image_url'],
        'quantity' => $quantity,
    ];
}

function remove_from_cart_session(int $id): void {
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
}

function require_login(): void {
    if (!is_logged_in()) {
        $_SESSION['flash'] = 'Connecte-toi pour continuer.';
        redirect('login.php');
    }
}

function set_flash(string $message): void {
    $_SESSION['flash'] = $message;
}

function get_flash(): ?string {
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $message = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $message;
}