
<?php
define("DBHOST", "localhost");
define("DBADMIN", "Admin_site");
define("DBADMINPASS", "admin");
define("DBNAME", "site-vote");

try {
    $dbadmin = new PDO("mysql:host=" . DBHOST . ";dbname=" . DBNAME, DBADMIN, DBADMINPASS );
    $dbadmin->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage());
}

?>