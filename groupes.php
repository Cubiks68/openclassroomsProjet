<?php
// J'initialise une session curl avec la fonction curl init
//Je lui passe en paramètre l'url de mon API je stock cette "connexion" dans une variable
$curl = curl_init("https://filrouge.uha4point0.fr/V2/music/groupes");
// curl.setopt définit un param pour la session $curl
//CURLOPT_RETURNTRANSFER, true permet de récupérer la réponse sous forme de chaine de caractères

curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
// curl_exec execute la requète curl et récupère le json.
// on le stock dans $data
$data = curl_exec($curl);
curl_close($curl);// on ferme la session curl $curl n'est plus utilisable


$result = json_decode($data, true); 
// Converti le json en tableau php et on le stock dans $result



foreach ($result as $groupe) {
    $idGroupe = $groupe["id"];
    echo "<section class= groupe_card>";
    echo "<ul>";
    echo "<li> Nom : " . htmlspecialchars($groupe['nom'] ?? "") ."</li>";
    echo "<li> Chanteur : " . htmlspecialchars($groupe['chanteur'] ?? 'inconnu')  ." </li>";
    echo "<li> Origin : " . htmlspecialchars($groupe['origin'] ?? 'Non renseigné')."</li>";
    echo "</ul>";
    echo "<button data-id =".$idGroupe." >Discographie</button>";
    echo "</section>";
}



// echo '<pre>';
// print_r($result);
// echo '</pre>';
?>
