<?php
require_once __DIR__ . '/app/functions.php';
session_destroy();
session_start();
set_flash('Déconnexion réussie.');
redirect('index.php');