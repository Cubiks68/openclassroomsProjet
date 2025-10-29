<?php
session_start();
?>

<!DOCTYPE html>

<html lang="fr">

<head>
  <meta charset="utf-8" />

  <title>Mon Blog</title>
  <link rel="stylesheet" href="css/accueil.css" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <!-- prépare le navigateur à établir une connexion avec les URL qui fournissent la police-->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Manrope&family=Montserrat&display=swap"
    rel="stylesheet" />
  <script src="javascript/affiche_winner.js"></script>
</head>

<body>

  <?php require_once(__DIR__ . '/fonction_php/header.php'); ?>

  <main>
    <section class="section">
      <h1>"Bienvenue"</h1>
    </section>
  <section class = "conteneur">
    <section class= "blocGauche">
      <section class="section">
        <div>
          <a href="collection.php" class="cta">Voir les groupes</a>
        </div>
      </section>
      <section class="section">
        <div>
          <a class="cta" href="vote.php">Vote pour ton groupe préféré</a>
        </div>
      </section>
      <section class="section">
        <div>
          <a class="cta" href="discographie.php">Voir la discographie</a>
        </div>
      </section>
    </section>
    <aside class="section_winner">
      <div><img src = "images/couronne.png" alt = "image de couronne"></div>
      <div id="winner" class="winner">
      </div>
    </aside>
  </section>
  </main>

  <?php require_once(__DIR__ . '/fonction_php/footer.php'); ?>

</body>

</html>