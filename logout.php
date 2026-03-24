<?php
require_once __DIR__ . '/app/functions.php';

unset($_SESSION['user'], $_SESSION['admin'], $_SESSION['cart']);

set_flash('Déconnexion réussie.');
redirect('index.php');