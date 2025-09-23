<?php
$curl = curl_init("https://filrouge.uha4point0.fr/V2/music/groupes");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$data = curl_exec($curl);
curl_close($curl);

$result = json_decode($data, true);


echo '<pre>';
print_r($result);
echo '</pre>';
?>
