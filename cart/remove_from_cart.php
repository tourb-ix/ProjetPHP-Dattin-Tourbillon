<?php

session_start();

require_once __DIR__ . '/../database/database.php';

/******************************************************************
 *          UTILISATEUR NON CONNECTE
 ******************************************************************/

if (!isset($_SESSION['email'])) {

    header('Location: ../login_register/register.php');
    exit;
}

$email = $_SESSION['email'];

$idMovie = (int)($_GET['id'] ?? 0);

/******************************************************************
 *          SUPPRESSION DU FILM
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
 *          RETOUR AU PANIER
 ******************************************************************/

header('Location: cart.php');
exit;