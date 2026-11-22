<!-- Cette page n'affiche aucun contenu HTML, 
 elle sert juste à exécuter une action d'ajout 
 au panier puis à rediriger l'utilisateur-->


<?php

session_start();    // permet d'accéder aux informations 
                    //de connexion enregistrées dans $_SESSION.

require_once __DIR__ . '/../database/database.php'; // Charge le fichier contenant la connexion PDO.

/******************************************************************
 *          UTILISATEUR NON CONNECTE
 ******************************************************************/

if (!isset($_SESSION['email'])) {   // Si aucun email n'est présent dans la session,
                                    // cela signifie que l'utilisateur n'est pas connecté.
                                    // Il est donc redirigé vers la page d'inscription.

    header('Location: ../login_register/register.php');
    exit;
}

/******************************************************************
*                    RECUPERATION DES DONNEES                     *
******************************************************************/

$email = $_SESSION['email'];    // Récupère l'adresse email de l'utilisateur connecté.
                                // Elle servira à identifier le propriétaire du panier.

$idMovie = (int)($_GET['id'] ?? 0); // Récupère l'identifiant du film transmis dans l'URL.
                                    // Par exemple, "add_to_cart.php?id=5", donnera : $idMovie = 5
                                    // et la conversion en entier empêche l'utilisation de caractères non numériques.

/******************************************************************
*                  VERIFICATION DE L'ID DU FILM                   *
******************************************************************/

if ($idMovie <= 0) {    // si aucun identifiant valide n'est reçu,
                        // on renvoie l'utilisateur vers la recherche.

    header('Location: ../search/search.php');
    exit;
}

/******************************************************************
*                        AJOUT AU PANIER                          *
******************************************************************/
//avec INSERT IGNORE, l'utilisateur peut cliquer plusieurs fois sur "Add to Cart", 
//il n'aura toujours qu'une seule ligne dans son panier
//en effet, si une erreur de doublon apparaît,
//il ignore silencieusement.
//sans le "ignore", le doublon email+id_film créait une erreur.
$request = $pdo->prepare(" 
    INSERT IGNORE INTO cart
    (
        email,
        id_movie
    )
    VALUES
    (
        ?,
        ?
    )
");

$request->execute([
    $email,
    $idMovie
]);

/******************************************************************
*                     RETOUR A LA RECHERCHE                       *
******************************************************************/

header('Location: ../search/search.php');

exit;