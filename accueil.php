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
</head>

<body>

  <?php require_once(__DIR__ . '/fonction_php/header.php'); ?>

  <main>
    <section class="section">
      <h1>"Bienvenue"</h1>
      <div class="presentation">
        <p>
          Sur cette page je vous présente le Top 3 de vos artistes préférés
        </p>
      </div>
    </section>

    <section class="section">
      <div class="classement">
        <div class="top2">
          <p>&#x1F948;</p>
          <a href="vote.php">
            <img
              src="images/The Beatles.png"
              alt="Photo de The Beatles"
              title="Découvre ma discographie" /></a>
        </div>
        <div class="top1">
          <div>
            <img
              src="images/couronne.png"
              alt="image de couronne"
              class="couronne" />
          </div>
          <div>
            <a href="vote.php"><img
                src="images/System Of A Down.png"
                alt="Photo de System Of A Down"
                title="Découvre ma discographie"
                class="winner" /></a>
          </div>
        </div>
        <div class="top3">
          <p>&#x1F949;</p>
          <a href="vote.php"><img
              src="images/Muse.png"
              alt="Photo de muse"
              title="Découvre ma discographie" /></a>
        </div>
      </div>

    </section>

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

  </main>

  <?php require_once(__DIR__ . '/fonction_php/footer.php'); ?>

</body>

</html>