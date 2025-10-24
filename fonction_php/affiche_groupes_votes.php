<?php

require_once(__DIR__ . '/../api/connectDB.php');

$stmt = $dbadmin->query("SELECT id, image FROM groupes");
$groupes = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($groupes as $groupe) {
    $imagePath = $groupe['image'];
    $idGroupe = $groupe['id'];
    if($imagePath){
        echo "<div><img src= \"$imagePath\" alt= \"image du groupe\" class = \"img_groupe\" id=\"$idGroupe\" draggable=\"true\"></div>";
    } else {
        echo "<div>Aucune image diponible</div>";
    }
}
    
?>
