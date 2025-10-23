<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <nav>
        <ul class="menu collection">
            <li><a href="accueil.php">Retour à l'accueil</a></li>

            <?php if (!empty($_SESSION["user"])): ?>
                <li>
                    Bonjour <strong><?= htmlspecialchars($_SESSION["user"]["pseudo"]) ?></strong>
                    — <a href="deconnexion.php">Déconnexion</a>
                </li>
            <?php else: ?>
                <li><a href="connexion.php">Connexion</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
