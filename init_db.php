<?php 
// Definition des constantes d'environnement 
define ("DBHOST", "localhost");
define ("DBROOT", "root");
define ("DBROOTPASS", "");
define ("DBNAME", "site-vote");
define ("DBUSER" , "Cyril");
define ("DBPASS" , "vote");

// DSN ( Data Source Name) de Connection 
$dsn = "mysql:host=".DBHOST;

// connection à la base
try {
    //on instancies PDO, $db est un objet PDO,c'est la porte d'entrée vers la bdd, ca sert par la suite a xecuter les requêtes
    $db = new PDO($dsn, DBROOT, DBROOTPASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "on est connectés. <br>";

    // on s'assure d'envoyer les infos en utf8
    $db->exec("SET NAMES utf8");

    // création de la base de donnée si absente
    $db->exec("CREATE DATABASE IF NOT EXISTS `" . DBNAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;");
    echo "✅ Base de donnée'".DBNAME."'créée ou déja existante. <br>";

    // création du nouvel utilisateur
    $db->exec("CREATE USER IF NOT EXISTS '" . DBUSER . "'@'localhost' IDENTIFIED BY '" . DBPASS . "';"); 
    echo "✅ Utilisateur '" . DBUSER . "' vérifié/créé.<br>";
    // attribution des droits sur la bdd

    $db->exec("GRANT ALL PRIVILEGES ON `" . DBNAME . "`.* TO '" . DBUSER . "'@'localhost';");
    $db->exec("FLUSH PRIVILEGES;");
    echo "✅ Droits attribués à l’utilisateur '" . DBUSER . "'.<br>";

    // reconnexion avec le nouvel utilisateur
    $db = new PDO("mysql:host=" . DBHOST . ";dbname=" . DBNAME, DBUSER, DBPASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Reconnexion réussie avec l’utilisateur '" . DBUSER . "'.<br>";

    // création des tables
    $db->exec("
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150) UNIQUE 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");
    $db->exec("
CREATE TABLE IF NOT EXISTS groupes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    chanteur VARCHAR(100),
    origin VARCHAR(100),
    utilisateur_id INT NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$db->exec("
CREATE TABLE IF NOT EXISTS albums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    groupe_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    piste INT,
    sortie VARCHAR(100),
    couverture VARCHAR(150),
    FOREIGN KEY (groupe_id) REFERENCES groupes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");


$db->exec("
CREATE TABLE IF NOT EXISTS genres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR (100) NOT NULL
    )ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$db->exec("
CREATE TABLE IF NOT EXISTS genres_albums (
    album_id INT NOT NULL,
    genre_id INT NOT NULL,
    PRIMARY KEY (album_id, genre_id),
    FOREIGN KEY (album_id) REFERENCES albums(id) ON DELETE CASCADE,
    FOREIGN KEY (genre_id) REFERENCES genres(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");





} catch (PDOException $e) {
    die("Erreur: ".$e->getMessage()); 
}






?>
