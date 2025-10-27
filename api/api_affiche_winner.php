<?php 
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once __DIR__ . '/connectDB.php';

$sql = "SELECT g.id as groupe_id, COUNT(*) AS total_votes, g.nom, g.image FROM groupes g JOIN votes v on v.groupe_id = g.id GROUP BY g.id ORDER BY total_votes DESC LIMIT 1";
$stmt = $dbadmin -> prepare($sql);
$stmt->execute();
$winner = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$winner){
    echo json_encode(['found' => false]);
    exit;
}

echo json_encode([
    'found' => true,
    'groupe_id' => (int)$winner['groupe_id'],
    'groupe_image' => $winner['image'],
    'groupe_nom' => $winner['nom'],
    'total_votes' => $winner['total_votes']
])

?>