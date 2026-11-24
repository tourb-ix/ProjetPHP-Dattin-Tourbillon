<!-- Cette page sert à supprimer un film du panier.

Elle est appelée lorsqu'un utilisateur 
clique sur "Remove" situé à côté d'un film dans son panier.

vérifie que l'utilisateur est connecté.
récupére l'email de l'utilisateur.
récupére l'identifiant du film à supprimer.
supprime ce film du panier dans la base de données.
redirige l'utilisateur vers la page du panier actualisée. -->



<?php

session_start();

require_once __DIR__ . '/../database/database.php';



/*****************************************************************
*                  UTILISATEUR CONNECTE?                         *
******************************************************************/

if (!isset($_SESSION['email'])) {

    header('Location: ../login_register/register.php');
    exit;
}

$email = $_SESSION['email'];

$idMovie = (int)($_GET['id'] ?? 0);



/******************************************************************
*                    SUPPRESSION DU FILM                          *
******************************************************************/

$request = $pdo->prepare("
    DELETE FROM cart
    WHERE email = ?
    AND id_movie = ?
");

$request->execute([
    $email,
    $idMovie
]);



/******************************************************************
*                      RETOUR AU PANIER                           *
******************************************************************/

header('Location: cart.php');
exit;