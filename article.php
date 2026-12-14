
<?php

require_once __DIR__ . '/libraries/utils.php';
require_once __DIR__ . '/libraries/models/Article.php';
require_once __DIR__ . '/libraries/models/Comment.php';

$article_id = (int) ($_GET['id'] ?? 0);

$articleModel = new Article();
$commentModel = new Comment();

$article = $articleModel->find($article_id);

if (!$article) {
    die("Cet article n'existe pas !");
}

$commentaires = $commentModel->findAllWithArticle($article_id);

render('templates/articles/show.html.php', [
    'pageTitle' => $article['title'],
    'article' => $article,
    'commentaires' => $commentaires,
    'article_id' => $article_id
]);
