<nav class="navbar">
    <div class="container nav-content">
        <a href="index.php">Accueil</a>
        <a href="decouvrir.php">Découvrir</a>
        <a href="activites.php">Activités</a>
        <a href="galerie.php">Galerie</a>
        <a href="contact.php">Contact</a>

        <?php if (isset($_SESSION["user_id"])): ?>
            <span class="welcome">Bonjour, <?= htmlspecialchars($_SESSION["nom"]) ?></span>
            <a href="deconnexion.php">Déconnexion</a>
        <?php else: ?>
            <a href="inscription.php">Inscription</a>
            <a href="connexion.php">Connexion</a>
        <?php endif; ?>
    </div>
</nav>
