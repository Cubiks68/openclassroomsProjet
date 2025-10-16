<?php
require_once(__DIR__ . '/connectDB.php');

$stmt = $dbadmin->query("SELECT * FROM albums");
$albums = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json; charset=utf-8');
echo json_encode($albums);

?>