
<?php

require_once __DIR__ . '/libraries/utils.php';
require_once __DIR__ . '/libraries/models/Article.php';
require_once __DIR__ . '/libraries/models/Comment.php';

$article_id = (int) ($_POST['article_id'] ?? 0);
$author = trim($_POST['author'] ?? '');
$content = trim($_POST['content'] ?? '');

if (!$article_id || $author === '' || $content === '') {
    die("Tous les champs sont obligatoires !");
}

$articleModel = new Article();
$commentModel = new Comment();

$article = $articleModel->find($article_id);

if (!$article) {
    die("Cet article n'existe pas !");
}

$commentModel->insert($article_id, $author, $content);

redirect('article.php?id=' . $article_id);
