<?php
require_once "config/db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Article invalide.");
}

$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();

if (!$article) {
    die("Article introuvable.");
}

include "includes/header.php";
?>

<article class="article-detail">
    <h2><?= htmlspecialchars($article["titre"]) ?></h2>

    <?php if (!empty($article["image"])): ?>
        <img src="images/<?= htmlspecialchars($article["image"]) ?>"
             alt="<?= htmlspecialchars($article["titre"]) ?>">
    <?php endif; ?>

    <p><?= nl2br(htmlspecialchars($article["contenu"])) ?></p>

    <p class="meta">
        Publié le <?= date("d/m/Y à H:i", strtotime($article["date_publication"])) ?>
    </p>
</article>

<h2>Commentaires</h2>

<?php
$com = $conn->prepare(
    "SELECT c.contenu, c.date_commentaire, u.nom
     FROM commentaires c
     INNER JOIN utilisateurs u ON c.utilisateur_id = u.id
     WHERE c.article_id = ?
     ORDER BY c.date_commentaire DESC"
);
$com->bind_param("i", $id);
$com->execute();
$commentaires = $com->get_result();
?>

<?php if ($commentaires->num_rows === 0): ?>
    <p>Aucun commentaire pour le moment.</p>
<?php else: ?>
    <?php while ($c = $commentaires->fetch_assoc()): ?>
        <div class="commentaire">
            <strong><?= htmlspecialchars($c["nom"]) ?></strong>
            <span class="meta">
                — <?= date("d/m/Y H:i", strtotime($c["date_commentaire"])) ?>
            </span>
            <p><?= nl2br(htmlspecialchars($c["contenu"])) ?></p>
        </div>
    <?php endwhile; ?>
<?php endif; ?>

<?php if (isset($_SESSION["user_id"])): ?>
    <form action="poster_commentaire.php" method="POST">
        <h3>Laisser un commentaire</h3>

        <input type="hidden" name="article_id" value="<?= (int)$id ?>">

        <label for="contenu">Votre commentaire</label>
        <textarea id="contenu" name="contenu"
                  placeholder="Écrivez votre commentaire..." required></textarea>

        <button type="submit">Publier le commentaire</button>
    </form>
<?php else: ?>
    <div class="info-box">
        <p>
            🔒 Vous devez être membre pour commenter.
            <a href="connexion.php">Se connecter</a>
            ou
            <a href="inscription.php">Créer un compte</a>.
        </p>
    </div>
<?php endif; ?>

<?php include "includes/footer.php"; ?>
