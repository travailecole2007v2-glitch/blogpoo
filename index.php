
<?php

require_once __DIR__ . '/libraries/utils.php';
require_once __DIR__ . '/libraries/models/Article.php';

$articleModel = new Article();

$articles = $articleModel->findAll();

render('templates/articles/index.html.php', [
    'pageTitle' => 'Accueil',
    'articles' => $articles
]);
