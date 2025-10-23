<?php
session_start();
// unset est une fonction qui supprime une variable
unset($_SESSION["user"]);

header("Location: connexion.php");



?>