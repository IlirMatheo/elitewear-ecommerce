<?php

session_start();

$url_base = "/elitewear/public";
// 1. Définir la racine du projet
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/app/functions.php';

// 2. Charger les routes
$routes = require BASE_PATH . '/routes/web.php';

// 3. Récupérer l'URL proprement
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// --- LE NETTOYAGE CRUCIAL ---
// On retire tout ce qui précède la route réelle (le dossier du projet)
$uri = str_replace('/elitewear/public', '', $uri);

// Si l'URI est vide ou juste un slash, on force à '/'
if ($uri === '' || $uri === '//') {
    $uri = '/';
}
// -----------------------------

// 4. Vérifier si la route existe dans ton tableau
if (array_key_exists($uri, $routes)) {
    // On construit le chemin vers le fichier dans app/
    $file = BASE_PATH . '/app/' . $routes[$uri];

    if (file_exists($file)) {
        require_once $file;
    } else {
        echo "Erreur : Le fichier <b>" . $routes[$uri] . "</b> est introuvable dans le dossier app/.";
    }
} else {
    // Optionnel : Affiche ce que PHP voit pour t'aider à débugger
    http_response_code(404);
    echo "<h1>404 - Page non trouvée</h1>";
    echo "L'URL demandée est : <b>" . $uri . "</b><br>";
    echo "Vérifie qu'elle existe bien dans ton fichier routes/web.php";
}