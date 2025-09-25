<?php

$curl = curl_init("https://filrouge.uha4point0.fr/V2/music/groupes");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$data = curl_exec($curl);
curl_close($curl);

$result = json_decode($data, true);

foreach ($result as $groupe) {
 echo "<ul class= groupe_card>";
 echo "<li> Nom : " . htmlspecialchars($groupe['nom'] ?? "") ."</li>";
 echo "<li> Chanteur : " . htmlspecialchars($groupe['chanteur'] ?? 'inconnu')  ." </li>";
 echo "<li> Origin : " . htmlspecialchars($groupe['origin'] ?? 'Non renseigné')."</li>";
 echo "</ul>";
}



// echo '<pre>';
// print_r($result);
// echo '</pre>';
?>
