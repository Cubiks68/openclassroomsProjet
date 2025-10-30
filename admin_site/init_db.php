<?php

session_start();

//if (!isset($_SESSION['user']) || $_SESSION['user']['admin'] !== 1) {
//    http_response_code(403);
//    die("🚫 Accès refusé : vous devez être administrateur pour exécuter cette action.");
//}


// Definition des constantes d'environnement 
define("DBHOST", "localhost");
define("DBROOT", "root");
define("DBROOTPASS", "");
define("DBNAME", "site-vote");
define("DBADMIN", "Admin_site");
define("DBPASSADMIN", "admin");     
define("API_groupes", "https://filrouge.uha4point0.fr/V2/music/groupes");
define("API_albums", "https://filrouge.uha4point0.fr/V2/music/albums");

function AppelApiData($url)
{
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true, // gere la redirection de l'url
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true, // sécurité SSL ( evite de se connecter a de faux https en vérifiant le ceertificat)
        CURLOPT_HTTPHEADER => [
            'Accept: application/json', // dit a l'API que je veux un retour format json
            'User-Agent: PHP-cURL-Client' // informe l'API que le client ecrit en PHP, je me présente 
        ]
    ]);
    $data_json = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE); // check si erreur coté API en fonction du code de retour
    $error = curl_error($curl); // check si erreur coté reseau ou curl
    curl_close($curl);



    if ($error) {
        die("❌ Erreur cURL lors de l'appel à $url : $error");
    }

    if ($httpCode !== 200) {
        die("❌ L'API $url a renvoyé le code HTTP $httpCode");
    }
    return json_decode($data_json, true);
}

$groupes = AppelApiData(API_groupes);
$albums = AppelApiData(API_albums);

function Validate_album($album)
{
    if (!isset($album['nom']) || !is_string($album['nom'])) return false;
    if (!isset($album['id']) || !is_int($album['id'])) return false;
    if (!isset($album['artiste']) || !is_int($album['artiste'])) return false;
    if (!isset($album['pistes']) || !is_int($album['pistes'])) return false;
    if (!isset($album['sortie']) || !is_string($album['sortie'])) return false;
    if (!isset($album['couverture']) || !is_string($album['couverture'])) return false;
    return true;
}
function Validate_groupe($groupe)
{
    if (!isset($groupe['nom']) || !is_string($groupe['nom'])) return false;
    if (!isset($groupe['id']) || !is_int($groupe['id'])) return false;
    if (!isset($groupe['chanteur']) || !is_string($groupe['chanteur'])) return false;
    if (!isset($groupe['origin']) || !is_string($groupe['origin'])) return false;
    // if (!isset($groupe['image']) || !is_string($groupe['image'])) return false;
    return true;
}



// connection à la base
try {
    //on instancies PDO, $db est un objet PDO,c'est la porte d'entrée vers la bdd, ca sert par la suite a xecuter les requêtes
    $db = new PDO("mysql:host=" . DBHOST, DBROOT, DBROOTPASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "on est connectés. <br>";

    // on s'assure d'envoyer les infos en utf8
    $db->exec("SET NAMES utf8");

    // création de la base de donnée si absente
    $db->exec("CREATE DATABASE IF NOT EXISTS `" . DBNAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;");
    echo "✅ Base de donnée'" . DBNAME . "'créée ou déja existante. <br>";

    // création du nouvel utilisateur
    $db->exec("CREATE USER IF NOT EXISTS '" . DBADMIN . "'@'localhost' IDENTIFIED BY '" . DBPASSADMIN . "';");
    echo "✅ Utilisateur '" . DBADMIN . "' vérifié/créé.<br>";
    // attribution des droits sur la bdd

    $db->exec("GRANT ALL PRIVILEGES ON `" . DBNAME . "`.* TO '" . DBADMIN . "'@'localhost';");
    $db->exec("FLUSH PRIVILEGES;");
    echo "✅ Droits attribués à l’utilisateur '" . DBADMIN . "'.<br>";

    // reconnexion avec le nouvel utilisateur
    $db = new PDO("mysql:host=" . DBHOST . ";dbname=" . DBNAME, DBADMIN, DBPASSADMIN);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Reconnexion réussie avec l’utilisateur '" . DBADMIN . "'.<br>";


    // Efface les tables

    $db->exec("SET FOREIGN_KEY_CHECKS = 0;");

    $db->exec("DROP TABLE IF EXISTS albums_genres"); 
    $db->exec("DROP TABLE IF EXISTS votes");         
    $db->exec("DROP TABLE IF EXISTS albums");        
    $db->exec("DROP TABLE IF EXISTS genres");        
    $db->exec("DROP TABLE IF EXISTS groupes");      
    $db->exec("DROP TABLE IF EXISTS utilisateurs");  

    $db->exec("SET FOREIGN_KEY_CHECKS = 1;");



    // création des tables
    $db->exec("
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NULL,
    email VARCHAR(150) NULL UNIQUE, 
    admin TINYINT(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");
    $db->exec("
CREATE TABLE IF NOT EXISTS groupes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    chanteur VARCHAR(100),
    origin VARCHAR(100),
    image VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");


    $db->exec("
CREATE TABLE IF NOT EXISTS albums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    groupe_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    pistes INT,
    sortie VARCHAR(100),
    couverture VARCHAR(150),
    FOREIGN KEY (groupe_id) REFERENCES groupes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");


    $db->exec("
CREATE TABLE IF NOT EXISTS genres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

    $db->exec("
CREATE TABLE IF NOT EXISTS albums_genres (
    album_id INT NOT NULL,
    genre_id INT NOT NULL,
    PRIMARY KEY (album_id, genre_id),
    FOREIGN KEY (album_id) REFERENCES albums(id) ON DELETE CASCADE,
    FOREIGN KEY (genre_id) REFERENCES genres(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

    $db->exec("
CREATE TABLE IF NOT EXISTS votes(
    id_vote INT AUTO_INCREMENT PRIMARY KEY,
    groupe_id INT NOT NULL ,
    utilisateur_id INT NOT NULL UNIQUE,
    FOREIGN KEY (groupe_id) REFERENCES groupes(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

    echo "✅ Tables créées avec succès <br>";

     // 🟩 INSERTION DU SUPER ADMIN
    $superAdminPass = password_hash("superadmin123", PASSWORD_DEFAULT);
    $sqlSuperAdmin = "INSERT INTO utilisateurs (pseudo, password, email, admin)
                      VALUES ('SuperAdmin', :pass, 'admin@example.com', 1)
                      ON DUPLICATE KEY UPDATE admin = 1;";
    $stmtAdmin = $db->prepare($sqlSuperAdmin);
    $stmtAdmin->execute([':pass' => $superAdminPass]);
    echo "✅ Super utilisateur 'SuperAdmin' ajouté avec succès.<br>";

    $sqlGroupe = "INSERT INTO groupes (id,  nom, chanteur, origin, image) VALUES (:id, :nom, :chanteur, :origin, :image )";
    $stmtGroupe = $db->prepare($sqlGroupe);
    
    foreach ($groupes as $groupe) { 
        
        if (Validate_groupe($groupe)) {
            
                $nom_groupe = $groupe['nom'];
                $imagePath = file_exists(__DIR__ . "/../images/$nom_groupe.png")
                ? "images/$nom_groupe.png"
                : null;

                $stmtGroupe->execute([
                ':id' => $groupe['id'],
                ':nom' => $groupe['nom'],
                ':chanteur' => $groupe['chanteur'],
                ':origin' => $groupe['origin'],
                ':image' => $imagePath
            ]);
        }
    }
    echo "✅Table groupes remplie avec succès <br>";

    // ✅ Préparation de la requête

    echo "✅Table users remplie avec succès <br>";

    $sqlAlbum = "INSERT INTO albums (id, groupe_id, nom, pistes, sortie, couverture) VALUES (:id, :groupe_id, :nom, :pistes, :sortie, :couverture)";
    $stmtAlbum = $db->prepare($sqlAlbum);

    // On boucle sur chaque album récupéré via l'API
    foreach ($albums as $album) {
        if (Validate_album($album)) {
            $stmtAlbum->execute([
                ':id' => $album['id'],
                ':groupe_id' => $album['artiste'],
                ':nom' => $album['nom'],
                ':pistes' => $album['pistes'],
                ':sortie' => $album['sortie'],
                ':couverture' => $album['couverture']
            ]);
        }
    }
    echo "✅Table albums remplie avec succès <br>";

    $sqlGenre = "INSERT IGNORE INTO genres (nom) VALUES (:nom)";
    $stmtGenre = $db->prepare($sqlGenre);
    $genres_uniques = [];

    foreach ($albums as $album) {
        if (isset($album['genre']) && is_array($album['genre'])) { // sécurité
            foreach ($album['genre'] as $genre) {
                $genres_uniques[$genre] = true; // on stocke le genre comme clé (pas de doublon)
            }
        }
    }

    // On récupère uniquement les noms des genres
    $genres_uniques = array_keys($genres_uniques); // transforme les clefs du tableau en valeur
    foreach ($genres_uniques as $nom_genre) {
        $stmtGenre->execute([
            ':nom' => $nom_genre
        ]);
    }
    echo "✅ Table 'genres' remplie avec succès<br>";

    $sqlAlbums_Genres = "INSERT IGNORE INTO albums_genres(album_id,genre_id) VALUES (:album_id, :genre_id)";
    $stmtAlbums_Genres = $db->prepare($sqlAlbums_Genres);

    $sqlSelect_Genres = "SELECT id FROM genres WHERE nom = :nom";
    $stmtSelect_Genres = $db->prepare($sqlSelect_Genres);

    foreach ($albums as $album) {
        if (isset($album['genre']) && is_array($album['genre'])) {
            $album_id = $album['id'];
            foreach ($album['genre'] as $nom_genre) {
                $stmtSelect_Genres->execute([':nom' => $nom_genre]); //renvoie la ligne de la table correspondante dnas le curseur PDO (pas dans une variable)
                $genre = $stmtSelect_Genres->fetch(PDO::FETCH_ASSOC); // permet de lire la ligne est de la mettre s/f de tableau

                if ($genre && isset($genre['id'])) {
                    $genre_id = $genre['id'];
                    $stmtAlbums_Genres->execute([
                    ':album_id' => $album_id,
                    ':genre_id' => $genre_id
                ]);
                }
                
            }
        }
    }
    echo "✅ Table 'albums_genres' remplie avec succès<br>";
} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage());
}
