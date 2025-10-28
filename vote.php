<?php
require_once(__DIR__ . '/fonction_php/verif_session.php');
?>


<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="utf-8">

    <title>Mon Blog</title>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/vote.css" />

    <link rel="preconnect" href="https://fonts.googleapis.com"> <!-- prépare le navigateur à établir une connexion avec les URL qui fournissent la police-->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope&family=Montserrat&display=swap" rel="stylesheet">
    <script type="module" src="albums.js" defer></script>


</head>

<body>

    <?php require_once(__DIR__ . '/fonction_php/header.php'); ?>

    <main>

        <h1> Vote </h1>
        <section class="section_vote">
            <div class="grid_album">
                <?php require_once(__DIR__.'/fonction_php/affiche_groupes_votes.php'); ?>
            </div>
            <div class= "vote_user">
                <h2> Glisse l'image du groupe pour lequel tu veux voter </h2>
                <div class = "btnDelete"></div>
                <div class = "dropZone" id="dropZone"></div>
            

            </div>
            
        </section>




    </main>
    <?php require_once(__DIR__ . '/fonction_php/footer.php'); ?>
    <script src="javascript/drag_and_drop.js"></script> 
</body>

</html>