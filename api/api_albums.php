<?php
require_once(__DIR__ . '/connectDB.php');

// $stmt = $dbadmin->query("SELECT * FROM albums");
// $albums = $stmt->fetchAll(PDO::FETCH_ASSOC);
$id_groupe = $_GET['id_groupe'] ?? null;

if ($id_groupe) {
    $stmt = $dbadmin->prepare("SELECT * FROM albums WHERE groupe_id = :id");
    $stmt->execute([':id' => $id_groupe]);
} else {
    $stmt = $dbadmin->query("SELECT * FROM albums");
}
$albums = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json; charset=utf-8');
echo json_encode($albums);

?>