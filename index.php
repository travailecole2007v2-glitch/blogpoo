
<?php

/**
 * 1. Connexion à la base de données
 */
require_once __DIR__ . '/libraries/database.php';
require_once __DIR__ . '/libraries/utils.php';

$pdo = getPdo();

/**
 * 2. Récupération des articles
 */
$resultats = $pdo->query('SELECT * FROM articles ORDER BY created_at DESC');
$articles = $resultats->fetchAll();

/**
 * 3. Affichage
 */
render('templates/articles/index.html.php', [
    'pageTitle' => 'Accueil',
    'articles' => $articles
]);
