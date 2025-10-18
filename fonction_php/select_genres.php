<?php
require_once(__DIR__ . '/../api/connectDB.php');

$stmt = $dbadmin->query("SELECT * FROM genres");
$genres = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($genres){
    foreach ($genres as $genre) {
        
        echo "<option value='".htmlspecialchars($genre['id'])."'>".htmlspecialchars($genre['nom'])."</option>";

    }
}
?>