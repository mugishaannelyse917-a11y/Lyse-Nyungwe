<?php
require_once "../config/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = trim($_POST["titre"] ?? "");
    $contenu = trim($_POST["contenu"] ?? "");
    $image = trim($_POST["image"] ?? "");

    if ($titre === "" || $contenu === "") {
        $erreur = "Le titre et le contenu sont obligatoires.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO articles (titre, contenu, image) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $titre, $contenu, $image);
        $stmt->execute();

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un article</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<main class="container">
    <h2>Ajouter un article</h2>

    <?php if ($erreur): ?>
        <div class="error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Titre</label>
        <input type="text" name="titre" required>

        <label>Contenu</label>
        <textarea name="contenu" required></textarea>

        <label>Nom de l'image</label>
        <input type="text" name="image" placeholder="exemple.jpg">

        <button type="submit">Ajouter</button>
    </form>

    <a href="index.php">Retour</a>
</main>
</body>
</html>
