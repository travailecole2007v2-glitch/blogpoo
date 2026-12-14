
<?php

require_once __DIR__ . '/libraries/utils.php';
require_once __DIR__ . '/libraries/models/Comment.php';

$comment_id = (int) ($_GET['id'] ?? 0);

$commentModel = new Comment();

$comment = $commentModel->find($comment_id);

if (!$comment) {
    die("Ce commentaire n'existe pas !");
}

$article_id = (int) $comment['article_id'];

$commentModel->delete($comment_id);

redirect('article.php?id=' . $article_id);
