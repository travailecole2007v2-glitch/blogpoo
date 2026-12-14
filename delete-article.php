
<?php

require_once __DIR__ . '/libraries/utils.php';
require_once __DIR__ . '/libraries/models/Article.php';

$article_id = (int) ($_GET['id'] ?? 0);

$articleModel = new Article();

$article = $articleModel->find($article_id);

if (!$article) {
    die("Cet article n'existe pas !");
}

$articleModel->delete($article_id);

redirect('index.php');
