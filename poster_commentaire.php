<?php
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit;
}

$article_id = filter_input(INPUT_POST, "article_id", FILTER_VALIDATE_INT);
$contenu = trim($_POST["contenu"] ?? "");

if (!$article_id || $contenu === "") {
    die("Données invalides.");
}

$stmt = $conn->prepare(
    "INSERT INTO commentaires (article_id, utilisateur_id, contenu)
     VALUES (?, ?, ?)"
);
$stmt->bind_param("iis", $article_id, $_SESSION["user_id"], $contenu);
$stmt->execute();

header("Location: article.php?id=" . $article_id);
exit;
?>