<?php
require_once(__DIR__ . '/connectDB.php');
session_start();
//recupérer l'id du front 
$id_groupe = $_POST['id_groupe'] ?? null;
//$id_groupe =1;
// verifie que $id_groupe n'est pas vide 
$id_user = $_SESSION["user"]["id"] ?? null;
if (!empty($id_groupe) && !empty($id_user)) {
    try {
        $stmt = $dbadmin->prepare("INSERT INTO votes ( groupe_id, utilisateur_id) VALUES (:groupe_id, :utilisateur_id)");
        $stmt->execute([
            ":groupe_id" => $id_groupe,
            ":utilisateur_id" => $id_user
        ]);
        echo json_encode(["success" => true, "message" => "✅ Vote enregistré"]);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // violation de contrainte UNIQUE
            http_response_code(409);
            echo json_encode(["success" => false, "message" => "⚠️ Vous avez déjà voté."]);
        } else {
            http_response_code(500);
            echo "Erreur SQL : " . $e->getMessage(); // a retirer en prod pour pas donner d'info sur la bdd
        }
    }
} else {
    http_response_code(400);
    echo "Données manquantes";
}
