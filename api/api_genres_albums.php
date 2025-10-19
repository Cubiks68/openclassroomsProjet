<?php
require_once(__DIR__ . '/connectDB.php');

$id_genre = intval($_GET['genre'] ?? null);
$stmt = null; 

if (!$id_genre || $id_genre===0){
    $stmt = $dbadmin->prepare("SELECT a.nom AS album_nom, a.pistes, a.sortie, a.couverture, g.nom AS groupe_nom
FROM albums a
INNER JOIN groupes g ON a.groupe_id = g.id
ORDER BY g.nom, a.sortie;
");
    $stmt->execute();
}
if ($id_genre) {
    $stmt = $dbadmin->prepare("SELECT a.nom AS album_nom, a.pistes, a.sortie, a.couverture, g.nom AS groupe_nom
FROM albums a
INNER JOIN groupes g ON a.groupe_id = g.id
INNER JOIN albums_genres ag ON a.id = ag.album_id
WHERE ag.genre_id = :genre_id
ORDER BY g.nom, a.sortie;
");
    $stmt->execute([':genre_id' => $id_genre]);
}
$albums = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json; charset=utf-8');
echo json_encode($albums);

?>