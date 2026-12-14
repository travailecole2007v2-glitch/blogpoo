<?php

require_once __DIR__ . '/libraries/database.php';
require_once __DIR__ . '/libraries/utils.php';

$articles = findAllArticles();

render('templates/articles/index.html.php', [
    'pageTitle' => 'Accueil',
    'articles' => $articles
]);