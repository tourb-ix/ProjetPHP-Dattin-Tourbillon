<?php

session_start();

require_once __DIR__ . '/../database/database.php';

if (!isset($_SESSION['email'])) {

    header('Location: ../login_register/register.php');
    exit;
}

$email = $_SESSION['email'];

try {

    $pdo->beginTransaction();

    $requestPurchase = $pdo->prepare("
        INSERT INTO purchase
        (
            date_purchase,
            email
        )
        VALUES
        (
            NOW(),
            ?
        )
    ");

    $requestPurchase->execute([
        $email
    ]);

    $idPurchase = $pdo->lastInsertId();

    $requestCart = $pdo->prepare("
        SELECT id_movie
        FROM cart
        WHERE email = ?
    ");

    $requestCart->execute([
        $email
    ]);

    $movies = $requestCart->fetchAll(PDO::FETCH_ASSOC);

    $requestMovie = $pdo->prepare("
        INSERT INTO is_in_purchase
        (
            id_movie,
            id_purchase
        )
        VALUES
        (
            ?,
            ?
        )
    ");

    foreach ($movies as $movie) {

        $requestMovie->execute([
            $movie['id_movie'],
            $idPurchase
        ]);
    }

    $requestDelete = $pdo->prepare("
        DELETE
        FROM cart
        WHERE email = ?
    ");

    $requestDelete->execute([
        $email
    ]);

    $pdo->commit();

    header(
        'Location: purchase_success.php?id='
        . $idPurchase
    );

    exit;

} catch (PDOException $error) {

    $pdo->rollBack();

    die(
        "Purchase error : "
        . $error->getMessage()
    );
}