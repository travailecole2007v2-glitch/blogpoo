
<?php

require_once __DIR__ . '/libraries/database.php';
require_once __DIR__ . '/libraries/utils.php';

$article_id = (int) ($_POST['article_id'] ?? 0);
$author = $_POST['author'] ?? '';
$content = $_POST['content'] ?? '';

if (!$article_id || !$author || !$content) {
    die("Tous les champs sont obligatoires !");
}

$article = findArticle($article_id);

if (!$article) {
    die("Cet article n'existe pas !");
}

insertComment($article_id, $author, $content);

redirect('article.php?id=' . $article_id);
