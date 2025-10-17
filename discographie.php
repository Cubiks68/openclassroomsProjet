<!DOCTYPE html>
<html lang="fr">

<head>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/discographie.css" />

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discographie</title>
</head>

<body>
    <?php require_once(__DIR__ . '/fonction_php/header.php'); ?>
    <main>
        <section>
            <form method="get" action="">
    <p>
        <label for="pays">Selectionne un genre</label><br>
        <select name="genre" id="genre">
            <option value="espagne">Espagne</option>
            <option value="royaume-uni">Royaume-Uni</option>
            <option value="canada">Canada</option>
            <option value="japon">Japon</option>
        </select>
    </p>
</form>
        </section>
        <section>
            <div class="container">
            </div>
        </section>
    </main>

    <?php require_once(__DIR__ . '/fonction_php/footer.php'); ?>

</body>

</html>