<?php
require_once "config/db.php";

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    if ($nom === "" || $email === "" || $mot_de_passe === "") {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";
    } elseif (strlen($mot_de_passe) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $existe = $stmt->get_result()->fetch_assoc();

        if ($existe) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $nom, $email, $hash);

            if ($stmt->execute()) {
                $_SESSION["user_id"] = $conn->insert_id;
                $_SESSION["nom"] = $nom;
                header("Location: index.php");
                exit;
            } else {
                $erreur = "Erreur lors de l'inscription.";
            }
        }
    }
}

include "includes/header.php";
?>

<h2>Créer un compte</h2>

<?php if ($erreur): ?>
    <div class="error"><?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<form method="POST" action="inscription.php">
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required>

    <button type="submit">S'inscrire</button>
</form>

<?php include "includes/footer.php"; ?>
