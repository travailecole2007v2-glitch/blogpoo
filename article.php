
<?php

require_once __DIR__ . '/libraries/database.php';
require_once __DIR__ . '/libraries/utils.php';

$article_id = (int) ($_GET['id'] ?? 0);

$article = findArticle($article_id);

if (!$article) {
    die("Cet article n'existe pas !");
}

$commentaires = findAllComments($article_id);

render('templates/articles/show.html.php', [
    'pageTitle' => $article['title'],
    'article' => $article,
    'commentaires' => $commentaires,
    'article_id' => $article_id
]);
