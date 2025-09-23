<!DOCTYPE html>

<html lang="fr">

<head>
  <meta charset="utf-8" />

  <title>Mon Blog</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <!-- prépare le navigateur à établir une connexion avec les URL qui fournissent la police-->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Manrope&family=Montserrat&display=swap"
    rel="stylesheet" />
</head>

<body>
  <header>

    <nav>
      <ul class="menu collection">
        <li><a href="acceuil.php"> Retour à l'accueil </a></li>
        <li><a href="panier_d_achat.html"> Mon panier</a></li>
      </ul>
    </nav>
  </header>

  <section class="section">
    <h1>Vote pour ton groupe préféré</h1>

  </section>

  <section class="section">
    <div class="conteneur">
      <div class="imgbox">
        <img src="images/Sod.png" alt="Photo de system of a down" />
      </div>
      <div class="box">
        <ul>
          <li><strong>Nom</strong>System Of A Down</li>
          <li><strong>Chanteur:</strong> Serj Tankian</li>
          <li><strong>Origin:</strong> Glendale</li>
        </ul>
        <input type="text" />
      </div>
      <div class="imgbox">
        <a href="groupes.php?">
          <img src="images/Mika.png" alt="Mika">
        </a>
      </div>
      <div class="box">
        <ul>
          <li><strong>Nom</strong>Mika</li>
          <li><strong>Chanteur:</strong> Michael Holbrook</li>
          <li><strong>Origin:</strong> Beyrouth</li>
        </ul>
        <input type="text" />
      </div>
      <div class="imgbox">
        <img src="images/muse.png" alt="Photo de msue" />
      </div>
      <div class="box">
        <ul>
          <li><strong>Nom</strong>Muse</li>
          <li><strong>Chanteur:</strong> Matthew Bellamy</li>
          <li><strong>Origin:</strong> Royaume-Unis</li>
        </ul>
        <input type="text" />
      </div>
      <div class="imgbox">
        <img src="images/Aiden.png" alt="Photo du groupe Aiden" />
      </div>
      <div class="box">
        <ul>
          <li><strong>Nom</strong>Aïden</li>
          <li><strong>Chanteur:</strong> William Francis</li>
          <li><strong>Origin:</strong> Seattle</li>
        </ul>
        <input type="text" />
      </div>
      <div class="imgbox">
        <img src="images/the%20Beatles.png" alt="Photo des Beatles" />
      </div>
      <div class="box">
        <ul>
          <li><strong>Nom</strong>The Beatles</li>
          <li><strong>Chanteur:</strong> John Lennon</li>
          <li><strong>Origin:</strong> Liverpool</li>
        </ul>
        <input type="text" />
      </div>
      <div class="imgbox">
        <img src="images/Booba.png" alt="Photo de Booba" />
      </div>
      <div class="box">
        <ul>
          <li><strong>Nom</strong>Booba</li>
          <li><strong>Chanteur:</strong> Elie Yaffa</li>
          <li><strong>Origin:</strong> Boulogne-Billancourt</li>
        </ul>
        <input type="text" />
      </div>
    </div>
  </section>

  <?php require_once(__DIR__ . '/footer.php'); ?>

</body>

</html>