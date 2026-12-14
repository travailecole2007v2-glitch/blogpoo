
<?php
/**
 * Retourne une connexion à la base de données
 */
function getPdo() {

    $pdo = new PDO(
        'mysql:host=localhost;dbname=blogpoo;charset=utf8',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    return $pdo;
}
function findAllArticles(): array
{
    $pdo = getPdo();

    $query = $pdo->prepare(
        "SELECT * FROM articles ORDER BY created_at DESC"
    );

    $query->execute();

    return $query->fetchAll();
}
/**
 * Retourne un article en fonction de son identifiant
 */
function findArticle(int $id): array|false
{
    $pdo = getPdo();

    $query = $pdo->prepare(
        "SELECT * FROM articles WHERE id = :id"
    );

    $query->execute([
        'id' => $id
    ]);

    return $query->fetch();
}
function findAllComments(int $article_id): array
{
    $pdo = getPdo();

    $query = $pdo->prepare(
        "SELECT * FROM comments WHERE article_id = :article_id ORDER BY created_at DESC"
    );

    $query->execute([
        'article_id' => $article_id
    ]);

    return $query->fetchAll();
}
function deleteArticle(int $id): void
{
    $pdo = getPdo();

    $query = $pdo->prepare(
        "DELETE FROM comments WHERE article_id = :id"
    );
    $query->execute(['id' => $id]);

    $query = $pdo->prepare(
        "DELETE FROM articles WHERE id = :id"
    );
    $query->execute(['id' => $id]);
}
function findComment(int $id): array|false
{
    $pdo = getPdo();

    $query = $pdo->prepare(
        "SELECT * FROM comments WHERE id = :id"
    );

    $query->execute([
        'id' => $id
    ]);

    return $query->fetch();
}
function deleteComment(int $id): void
{
    $pdo = getPdo();

    $query = $pdo->prepare(
        "DELETE FROM comments WHERE id = :id"
    );

    $query->execute([
        'id' => $id
    ]);
}
function insertComment(int $article_id, string $author, string $content): void
{
    $pdo = getPdo();

    $query = $pdo->prepare(
        "INSERT INTO comments (article_id, author, content, created_at)
         VALUES (:article_id, :author, :content, NOW())"
    );

    $query->execute([
        'article_id' => $article_id,
        'author' => $author,
        'content' => $content
    ]);
}