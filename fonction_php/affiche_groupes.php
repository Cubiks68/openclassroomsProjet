<?php

require_once(__DIR__ . '/../api/connectDB.php');

$stmt = $dbadmin->query("SELECT * FROM groupes");
$groupes = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($groupes as $groupe) {
    
    echo "<section class= groupe_card>";
    echo "<ul>";
    echo "<li> Nom : " . htmlspecialchars($groupe['nom'] ?? "") ."</li>";
    echo "<li> Chanteur : " . htmlspecialchars($groupe['chanteur'] ?? 'inconnu')  ." </li>";
    echo "<li> Origin : " . htmlspecialchars($groupe['origin'] ?? 'Non renseigné')."</li>";
    echo "</ul>";
    echo "<button onclick=\"openPopup(".htmlspecialchars($groupe['id']).")\" class= boutonDiscographie >Discographie</button>";
    echo "</section>";
}
?>
