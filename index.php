<?php
session_start();

if (!empty($_POST)) {
    if (
        isset($_POST["pseudo"], $_POST["password"])
        && !empty($_POST["pseudo"]) && !empty($_POST["password"])
    ) {
        require_once(__DIR__ . '/api/connectDB.php');
        $sql = "SELECT* FROM `utilisateurs` WHERE `pseudo` = :pseudo";
        $stmt = $dbadmin->prepare($sql);
        $stmt->bindValue(":pseudo", $_POST["pseudo"], PDO::PARAM_STR);
        $stmt->execute();

        $user = $stmt->fetch();

        if (!$user) {
            die("Pseudo et/ou mot de passe incorrect(s)");
        }
        // si user existe on vérifie le mdp
        if (!password_verify($_POST["password"], $user["password"])) {
            die("Pseudo et/ou mot de passe incorrect(s)");
        };
        // on stocks dans $_SESSION les infos du user
        $_SESSION["user"] = [
            "id" => $user["id"],
            "pseudo" => $user["pseudo"],
            "admin" => (int)$user["admin"]
        ];

        // On redirige vers page d'accueil
        //header("location: accueil.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Metal+Mania&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/connexion.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php require_once(__DIR__ . '/fonction_php/header.php'); ?>

    <main>
        <div class="formulaire">
            <div>
                <h1 class="titre">Connexion</h1>
            </div>
            <form action="" method="post">
                <div class="champs">
                    <label for="pseudo">Pseudo</label>
                    <input type="text" name="pseudo" id="pseudo" placeholder="Pseudo">
                </div>
                <div class="champs">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Password">
                </div>

                <button type="submit" class="submit">Se connecter</button>


            </form>
            <p>Si tu n'as pas encore de compte: <a href="inscription.php" alt="lien pour s'inscrire" >Inscris-toi ici</a></p>

        </div>
    </main>
    <audio id="audio-connexion" src="son/laugh.mp3"></audio>
<script>
document.querySelector('form').addEventListener('submit', async function(e) {
    e.preventDefault();
    // Prépare les données du form
    const pseudo = document.getElementById('pseudo').value;
    const password = document.getElementById('password').value;
    // POST AJAX vers le serveur
    try {
        const response = await fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `pseudo=${encodeURIComponent(pseudo)}&password=${encodeURIComponent(password)}`,
            credentials: 'same-origin' // Ajoute cette ligne !
        });
        const text = await response.text();
        // Si le login est bon, il n'y a pas d'erreur dans la réponse
        if (!text.includes('incorrect')) {
            var audio = document.getElementById('audio-connexion');
            audio.currentTime = 0;
            audio.play();
            setTimeout(() => { window.location.href = 'accueil.php'; }, 3000);
        } else {
            alert("Pseudo et/ou mot de passe incorrect(s)");
        }
    } catch (err) {
        alert("Erreur technique.");
    }
});
</script>

</body>

</html>