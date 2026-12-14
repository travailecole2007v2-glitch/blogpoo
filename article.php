
<?php

/**
 * 1. Récupération du paramètre id
 */
$article_id = null;

if (!empty($_GET['id']) && ctype_digit($_GET['id'])) {
    $article_id = $_GET['id'];
}

if (!$article_id) {
    die("Vous devez préciser un paramètre `id` dans l'URL !");
}

/**
 * 2. Connexion à la base de données
 */
require_once __DIR__ . '/libraries/database.php';
require_once __DIR__ . '/libraries/utils.php';

$pdo = getPdo();

/**
 * 3. Récupération de l'article
 */
$query = $pdo->prepare("SELECT * FROM articles WHERE id = :article_id");
$query->execute(['article_id' => $article_id]);
$article = $query->fetch();

/**
 * 4. Récupération des commentaires
 */
$query = $pdo->prepare("SELECT * FROM comments WHERE article_id = :article_id");
$query->execute(['article_id' => $article_id]);
$commentaires = $query->fetchAll();

/**
 * 5. Affichage
 */
render('templates/articles/show.html.php', [
    'pageTitle' => $article['title'],
    'article' => $article,
    'commentaires' => $commentaires
]);