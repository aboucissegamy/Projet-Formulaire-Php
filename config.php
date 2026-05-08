<?php

$serveur = "localhost";

$utilisateur = "root";

$motdepasse = "";

$base = "formulaire";

/*
    Connexion MySQL
*/
$connexion = mysqli_connect
(
    $serveur,
    $utilisateur,
    $motdepasse,
    $base
);

/*
    Vérification connexion
*/
if (!$connexion) 
{

    die(
        "Erreur connexion : "
        . mysqli_connect_error()
    );
}


?>