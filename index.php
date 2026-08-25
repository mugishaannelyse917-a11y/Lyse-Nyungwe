<?php
require_once "../config/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM articles ORDER BY date_publication DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - Lyse Nyungwe</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<main class="container">
    <section class="hero">
        <h2>Administration de Lyse Nyungwe</h2>
        <p>Bienvenue <?= htmlspecialchars($_SESSION["admin_nom"]) ?></p>
        <a class="btn" href="ajouter_article.php">Ajouter un article</a>
        <a class="btn" href="logout.php">Déconnexion</a>
    </section>

    <h2>Articles</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>

        <?php while ($article = $result->fetch_assoc()): ?>
        <tr>
            <td><?= (int)$article["id"] ?></td>
            <td><?= htmlspecialchars($article["titre"]) ?></td>
            <td><?= date("d/m/Y", strtotime($article["date_publication"])) ?></td>
            <td class="admin-actions">
                <a href="modifier_article.php?id=<?= (int)$article["id"] ?>">Modifier</a>
                <a href="supprimer_article.php?id=<?= (int)$article["id"] ?>"
                   onclick="return confirm('Supprimer cet article ?')">Supprimer</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</main>
</body>
</html>
