
<?php

require_once __DIR__ . '/../database.php';

class Article
{
    public function findAll(): array
    {
        $pdo = getPdo();

        $query = $pdo->prepare(
            "SELECT * FROM articles ORDER BY created_at DESC"
        );

        $query->execute();

        return $query->fetchAll();
    }

    public function find(int $id): array|false
    {
        $pdo = getPdo();

        $query = $pdo->prepare(
            "SELECT * FROM articles WHERE id = :id"
        );

        $query->execute(['id' => $id]);

        return $query->fetch();
    }

    public function delete(int $id): void
    {
        $pdo = getPdo();

        $pdo->prepare(
            "DELETE FROM comments WHERE article_id = :id"
        )->execute(['id' => $id]);

        $pdo->prepare(
            "DELETE FROM articles WHERE id = :id"
        )->execute(['id' => $id]);
    }
}
