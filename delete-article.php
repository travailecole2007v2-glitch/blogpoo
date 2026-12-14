
<?php

require_once __DIR__ . '/libraries/database.php';
require_once __DIR__ . '/libraries/utils.php';

$comment_id = (int) ($_GET['id'] ?? 0);

$comment = findComment($comment_id);

if (!$comment) {
    die("Ce commentaire n'existe pas !");
}

$article_id = (int) $comment['article_id'];

$pdo = getPdo();

$query = $pdo->prepare(
    "DELETE FROM comments WHERE id = :id"
);

$query->execute([
    'id' => $comment_id
]);

redirect('article.php?id=' . $article_id);
