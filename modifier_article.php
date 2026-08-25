<?php
require_once "../config/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = trim($_POST["titre"] ?? "");
    $contenu = trim($_POST["contenu"] ?? "");
    $image = trim($_POST["image"] ?? "");

    $stmt = $conn->prepare(
        "UPDATE articles SET titre = ?, contenu = ?, image = ? WHERE id = ?"
    );
    $stmt->bind_param("sssi", $titre, $contenu, $image, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un article</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<main class="container">
    <h2>Modifier un article</h2>

    <form method="POST">
        <label>Titre</label>
        <input type="text" name="titre"
               value="<?= htmlspecialchars($article["titre"]) ?>" required>

        <label>Contenu</label>
        <textarea name="contenu" required><?= htmlspecialchars($article["contenu"]) ?></textarea>

        <label>Nom de l'image</label>
        <input type="text" name="image"
               value="<?= htmlspecialchars($article["image"] ?? "") ?>">

        <button type="submit">Enregistrer</button>
    </form>

    <a href="index.php">Retour</a>
</main>
</body>
</html>
