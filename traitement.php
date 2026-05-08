<?php

/*
    Connexion base
*/
include "config.php";

/*
    Vérifie formulaire envoyé
*/
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    /*
        Sécurisation données
    */
    $nom = htmlspecialchars($_POST["nom"]);

    $email = htmlspecialchars($_POST["email"]);

    $message = htmlspecialchars($_POST["message"]);

    /*
        Requête SQL préparée
    */
    $requete = mysqli_prepare
    (

        $connexion,

        "INSERT INTO contacts
        (nom, email, message)

        VALUES (?, ?, ?)"
    );

    /*
        Liaison paramètres
    */
    mysqli_stmt_bind_param(

        $requete,

        "sss",

        $nom,

        $email,

        $message
    );

    /*
        Exécution
    */
    if (mysqli_stmt_execute($requete)) 
    {

        echo "Message enregistré avec succès";

    } else {

        echo "Erreur : "
            . mysqli_error($connexion);
    }

    /*
        Fermeture
    */
    mysqli_stmt_close($requete);

    mysqli_close($connexion);
}

?>