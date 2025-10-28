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
        header("location: accueil.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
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
</body>

</html>