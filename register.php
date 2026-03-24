<?php
require_once __DIR__ . '/app/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        set_flash('Tous les champs sont obligatoires.', 'error');
        redirect('register.php');
    }

    $stmt = db()->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $exists = $stmt->get_result()->fetch_assoc();

    if ($exists) {
        set_flash('Cet email existe déjà.', 'error');
        redirect('register.php');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = db()->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $name, $email, $hash);
    $stmt->execute();

    $_SESSION['user'] = [
        'id' => db()->insert_id,
        'name' => $name,
        'email' => $email,
    ];

    set_flash('Compte créé avec succès.', 'success');
    redirect('index.php');
}

require_once __DIR__ . '/app/partials/header.php';
?>

<section class="container">
    <h1 class="page-title">Inscription</h1>
    <div class="form-card">
        <form class="form-grid" method="post" action="">
            <input class="input" type="text" name="name" placeholder="Nom complet">
            <input class="input" type="email" name="email" placeholder="Adresse email">
            <input class="input" type="password" name="password" placeholder="Mot de passe">
            <button class="btn" type="submit">Créer mon compte</button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/app/partials/footer.php'; ?>