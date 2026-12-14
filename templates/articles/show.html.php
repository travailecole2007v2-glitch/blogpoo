
<h1><?= htmlspecialchars($article['title']) ?></h1>

<small>Écrit le <?= htmlspecialchars($article['created_at']) ?></small>

<p><?= htmlspecialchars($article['introduction']) ?></p>

<hr>

<div>
    <?= $article['content'] ?>
</div>

<hr>

<h2>Commentaires</h2>

<?php foreach ($commentaires as $commentaire): ?>
    <div>
        <strong><?= htmlspecialchars($commentaire['author']) ?></strong>

        <p><?= htmlspecialchars($commentaire['content']) ?></p>

        <small><?= htmlspecialchars($commentaire['created_at']) ?></small>

        <p>
            <a href="delete-comment.php?id=<?= (int) $commentaire['id'] ?>"
               onclick="return confirm('Voulez-vous vraiment supprimer ce commentaire ?')">
                Supprimer le commentaire
            </a>
        </p>
    </div>
    <hr>
<?php endforeach; ?>

<form action="save-comment.php" method="POST">
    <h3>Vous voulez réagir ? N'hésitez pas les bros !</h3>

    <input type="text" name="author" placeholder="Votre pseudo !" required>

    <textarea name="content" cols="30" rows="10"
        placeholder="Votre commentaire ..." required></textarea>

    <input type="hidden" name="article_id" value="<?= (int) $article_id ?>">

    <button type="submit">Commenter !</button>
</form>
