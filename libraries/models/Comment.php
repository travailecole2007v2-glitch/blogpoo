
<?php

require_once __DIR__ . '/../database.php';

class Comment
{
    public function findAllWithArticle(int $article_id): array
    {
        $pdo = getPdo();

        $query = $pdo->prepare(
            "SELECT * FROM comments
             WHERE article_id = :article_id
             ORDER BY created_at DESC"
        );

        $query->execute(['article_id' => $article_id]);

        return $query->fetchAll();
    }

    public function find(int $id): array|false
    {
        $pdo = getPdo();

        $query = $pdo->prepare(
            "SELECT * FROM comments WHERE id = :id"
        );

        $query->execute(['id' => $id]);

        return $query->fetch();
    }

    public function delete(int $id): void
    {
        $pdo = getPdo();

        $query = $pdo->prepare(
            "DELETE FROM comments WHERE id = :id"
        );

        $query->execute(['id' => $id]);
    }

    public function insert(
        int $article_id,
        string $author,
        string $content
    ): void {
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
}
