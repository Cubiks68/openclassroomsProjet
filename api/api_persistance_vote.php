<?php 
session_start();
require_once(__DIR__ . '/connectDB.php');
$user_id = $_SESSION["user"]["id"];

if (!empty($user_id)){
    $stmt = $dbadmin->prepare(
        "SELECT v.groupe_id, g.image
        FROM votes v 
        JOIN groupes g ON groupe_id = g.id 
        WHERE utilisateur_id = :utilisateur_id"
        );
    $success = $stmt->execute([
        ':utilisateur_id' => $user_id
    ]);
    $groupe_vote = $stmt->fetch(PDO :: FETCH_ASSOC);

    if($groupe_vote){
        $result['has_voted'] = true;
        $result['image'] = $groupe_vote['image'];
    }else {
        $result['has_voted'] = false;
    }

    
} else {
    $result['has_voted'] = false;
}

echo json_encode($result);




?>