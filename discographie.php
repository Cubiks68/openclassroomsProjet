<!DOCTYPE html>
<html lang="fr">

<head>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/discographie.css" />

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discographie</title>
    <script src="javascript/affichage_album_par_genre.js" defer></script>
</head>

<body>
    <?php require_once(__DIR__ . '/fonction_php/header.php'); ?>
    <main>
        <section>
            <form method="get" action=''>

                <p>

                    <label for="genre">Choisissez un genre</label><br>

                    <select name="genre" id="genre">

                        <option value="0">--Tous les albums--</option>
                        <?php require_once(__DIR__ . '/fonction_php/select_genres.php'); ?>

                    </select>
                </p>
            </form>
        </section>

        <section>
            <div class="container" id="albums_tries"></div>
            <div id="pagination"></div>

        </section>
    </main>

    <?php require_once(__DIR__ . '/fonction_php/footer.php'); ?>

</body>

</html>