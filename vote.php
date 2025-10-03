<!DOCTYPE html>

<html lang="fr">

<head>
  <meta charset="utf-8" />

  <title>Mon Blog</title>
  <link rel="stylesheet" href="vote.css" />
  <link rel="stylesheet" href="style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <!-- prépare le navigateur à établir une connexion avec les URL qui fournissent la police-->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Manrope&family=Montserrat&display=swap"
    rel="stylesheet" />
</head>

<body>

  <?php require_once(__DIR__ . '/header.php'); ?>

  <main>
    <section class="section">
      <h1>Vote pour ton groupe préféré</h1>

    </section>

    <div class="fiche_groupe">
      <?php require_once(__DIR__ . '/groupes.php'); ?>
    </div>
  </main>
  
  <?php require_once(__DIR__ . '/footer.php'); ?>

</body>

</html>