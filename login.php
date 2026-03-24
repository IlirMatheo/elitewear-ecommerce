<?php
require_once __DIR__ . '/app/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmtAdmin = db()->prepare("SELECT id, name, email, password_hash FROM admins WHERE email = ? LIMIT 1");
    $stmtAdmin->bind_param('s', $email);
    $stmtAdmin->execute();
    $admin = $stmtAdmin->get_result()->fetch_assoc();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        unset($_SESSION['user']);

        $_SESSION['admin'] = [
            'id' => (int) $admin['id'],
            'name' => $admin['name'],
            'email' => $admin['email'],
        ];

        set_flash('Connexion administrateur réussie.', 'success');
        redirect('admin/index.php');
    }

    $stmtUser = db()->prepare("SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1");
    $stmtUser->bind_param('s', $email);
    $stmtUser->execute();
    $user = $stmtUser->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password_hash'])) {
        unset($_SESSION['admin']);

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
        ];

        set_flash('Connexion réussie.', 'success');
        redirect('index.php');
    }

    set_flash('Erreur d’identification.', 'error');
    redirect('login.php');
}

require_once __DIR__ . '/app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Connexion</h1>

    <div class="form-card">
        <form class="form-grid" method="post" action="">
            <input class="input" type="email" name="email" placeholder="Adresse email" required>

            <input class="input" type="password" name="password" placeholder="Mot de passe" required>

            <button class="btn" type="submit">Se connecter</button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/app/partials/footer.php'; ?>