<?php
session_start();
?>


<!DOCTYPE html>

<html lang="fr">

<head>
  <meta charset="utf-8" />

  <title>Mon Blog</title>
  <link rel="stylesheet" href="css/popup.css"  />
  <link rel="stylesheet" href="css/collection.css" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <!-- prépare le navigateur à établir une connexion avec les URL qui fournissent la police-->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Manrope&family=Montserrat&display=swap"
    rel="stylesheet" />
  <script src="javascript/functionsAlbums.js" defer></script>
</head>

<body>

  <?php require_once(__DIR__ . '/fonction_php/header.php'); ?>

  <main>
    <section class="section">
      <h1>Liste des groupes</h1>

    <?php if (isset($_SESSION['user']) && $_SESSION['user']['admin'] === 1): ?> 
    <section class="section_reinit">
        <img src="./images/citrouille.png" title="Réinitialisation de la base de donnée" alt="Réinitialisation de la base de donnée" class= "btn_actualisation" id= "Actualisation_album">
    </section>
      <?php endif; ?>

    <div class="fiche_groupe">
      <?php require_once(__DIR__ . '/fonction_php/affiche_groupes.php'); ?>
    </div>

    <section>
      <div class="overlay_popup">
        <div class="content_popup">
          <div id= "fiche_album" class="fiche_album">

          </div>
          <button onclick="closePopup()">x</button> 
        </div>
        
      </div> 
    </section>  

    
  </main>
  
  <?php require_once(__DIR__ . '/fonction_php/footer.php'); ?>

</body>

</html>