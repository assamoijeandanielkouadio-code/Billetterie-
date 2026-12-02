<?php
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$base = "billetterie_nae";

$connexion = new mysqli($serveur, $utilisateur, $motdepasse, $base);

if ($connexion->connect_error) {
    die("Erreur de connexion : " . $connexion->connect_error);
}

$connexion->set_charset("utf8mb4");

echo "Connexion à la base de données réussie !";
?>