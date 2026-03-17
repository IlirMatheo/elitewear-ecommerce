<?php
require_once __DIR__ . '/app/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare("SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        set_flash('Identifiants invalides.');
        redirect('login.php');
    }

    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
    ];

    set_flash('Connexion réussie.');
    redirect('index.php');
}

require_once __DIR__ . '/app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Connexion</h1>
    <div class="form-card">
        <form class="form-grid" method="post" action="">
            <input class="input" type="email" name="email" placeholder="Adresse email">
            <input class="input" type="password" name="password" placeholder="Mot de passe">
            <button class="btn" type="submit">Se connecter</button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/app/partials/footer.php'; ?>