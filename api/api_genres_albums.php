<?php
require_once(__DIR__ . '/connectDB.php');

$id_genre = intval($_GET['genre'] ?? null);
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 5;
$offset = ($page - 1)*$limit; // calcul combien d'album sauter avant de commencer a afficher
$stmt = null; 

if (!$id_genre || $id_genre===0){

 // Requête pour récupérer tous les albums sans filtrage par genre

    $stmt = $dbadmin->prepare("
    SELECT a.nom AS album_nom, a.pistes, a.sortie, a.couverture, g.nom AS groupe_nom
FROM albums a
INNER JOIN groupes g ON a.groupe_id = g.id
ORDER BY g.nom, a.sortie
LIMIT :limit OFFSET :offset
"); 
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
}
if ($id_genre > 0) {

    $stmt = $dbadmin->prepare("
    SELECT a.nom AS album_nom, a.pistes, a.sortie, a.couverture, g.nom AS groupe_nom
FROM albums a
INNER JOIN groupes g ON a.groupe_id = g.id
INNER JOIN albums_genres ag ON a.id = ag.album_id
WHERE ag.genre_id = :genre_id
ORDER BY g.nom, a.sortie
LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':genre_id', $id_genre, PDO::PARAM_INT);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
}
$albums = $stmt->fetchAll(PDO::FETCH_ASSOC);
// calcul des résultats pour pagination
if ($id_genre === 0) {
    $total = (int) $dbadmin->query("SELECT COUNT(*) FROM albums")->fetchColumn();
} else {
    $countStmt = $dbadmin->prepare("
        SELECT COUNT(*) FROM albums a
        INNER JOIN albums_genres ag ON a.id = ag.album_id
        WHERE ag.genre_id = :genre_id
    ");
    $countStmt->execute([':genre_id' => $id_genre]);
    $total = (int) $countStmt->fetchColumn();
}

$total_pages = (int) ceil($total / $limit);

// Renvoi JSON structuré
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'albums' => $albums,
    'pagination' => [
        'page' => $page,
        'total_pages' => $total_pages,
        'limit' => $limit,
        'total' => $total
    ]
], JSON_UNESCAPED_UNICODE);