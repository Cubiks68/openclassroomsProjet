<?php
session_start();
// on vérifie si le form a été envoyé 
if (!empty($_POST)) {
    if (
        isset($_POST["pseudo"], $_POST["password"], $_POST["email"]) && !empty($_POST["pseudo"])
        && !empty($_POST["password"]) && !empty($_POST["email"])
    ) {
        //on récupère les données en les protégeant
        $pseudo = strip_tags($_POST["pseudo"]); // Retire toute balise du pseudo

        if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
            die("ladresse email est incorrecte");
        }
        // on va hasher le mot de passe 
        $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

        // onl'enregistre

        require_once(__DIR__ . '/api/connectDB.php');
        $sql = "INSERT INTO `utilisateurs`(`pseudo`, `password`, `email`) VALUES(:pseudo, :password, :email )";
        $stmt = $dbadmin->prepare($sql);
        $stmt->bindValue(":pseudo", $pseudo, PDO::PARAM_STR);
        $stmt->bindValue(":password", $password, PDO::PARAM_STR);
        $stmt->bindValue(":email", $_POST["email"], PDO::PARAM_STR);
        $stmt->execute();

        // on récupère l'id
        $id = $dbadmin->lastInsertId();

        // on connectera l'utilisateur

        // on stocks dans $_SESSION les infos du user
        $_SESSION["user"] = [
            "id" => $id,
            "pseudo" => $pseudo,
            "admin" => 0
        ];

        // On redirige vers page d'accueil
        header("location: accueil.php");
        exit;
    } else {
        die("Le formulaire est incomplet.");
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
                <h1 class="titre">INSCRIPTION</h1>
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
                <div class="champs">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="Email">
                </div>

                <button type="submit" class="submit">M'inscrire</button>


            </form>

        </div>
    </main>
</body>

</html>