<?php
// Lire le fichier JSON
$json = file_get_contents("groupes.json");
$groupes = json_decode($json, true); // tableau d'objets

// Récupérer le groupe demandé dans l'URL
$nom = $_GET['nom'] ?? null;

$infos = null;
if ($nom) {
    foreach ($groupes as $groupe) {
        if (strcasecmp($groupe['nom'], $nom) == 0) { // insensible à la casse
            $infos = $groupe;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?php echo $infos['nom'] ?? "Groupe inconnu"; ?></title>
</head>

<body>
    <?php if ($infos): ?>
        <h1><?php echo $infos['nom']; ?></h1>
        <p><strong>Chanteur :</strong> <?php echo $infos['chanteur']; ?></p>
        <p><strong>Ville d'origine :</strong> <?php echo $infos['origin']; ?></p>
        <p><strong>ID :</strong> <?php echo $infos['id']; ?></p>
    <?php else: ?>
        <p>Groupe introuvable.</p>
    <?php endif; ?>

    <p><a href="vote.php">⬅ Retour au vote</a></p>
</body>

</html>