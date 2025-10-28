<?php 
session_start();
require_once(__DIR__ . '/connectDB.php');

$id_user = $_SESSION["user"]["id"] ?? null;
if ($id_user){

        $stmt = $dbadmin->prepare("DELETE FROM votes WHERE utilisateur_id = :id");
        $success = $stmt->execute([
        ':id' => $id_user
    ]);
    echo json_encode(['success' => $success]);

    
} else {
    echo json_encode (['success' => false, 'message' => 'Utilisateur non connecté']);
}


?>