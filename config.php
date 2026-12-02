<?php
// Configuration locale WampServer
$DB_HOST = "localhost";
$DB_NAME = "billetterie_nae";
$DB_USER = "root";
$DB_PASS = ""; // Mets ici le mot de passe MySQL si tu en as un.

define("ADMIN_USER", "admin");
define("ADMIN_PASSWORD", "Nae2026!Change"); // À changer avant la mise en ligne.

$connexion = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($connexion->connect_error) {
    die("Connexion à la base impossible. Vérifie config.php et MySQL.");
}
$connexion->set_charset("utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>