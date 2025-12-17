<?php
$host = "localhost";
$dbname = "gestion_taches";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //si une requete SQL echoue lance une vraie erreur EXPLICITE
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
