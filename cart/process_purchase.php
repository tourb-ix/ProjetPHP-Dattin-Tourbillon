<!-- Cette page est le processus de validation d'un achat:
lorsqu'un utilisateur clique sur "Confirm Purchase", 
cette page s'exécute en arrière-plan et réalise toutes 
les opérations nécessaires pour transformer le contenu 
du panier en achat définitif. -->

<?php
session_start();

require_once __DIR__ . '/../database/database.php';

if (!isset($_SESSION['email'])) {   // Vérifie si l'utilisateur est connecté.
    header('Location: ../login_register/register.php');
    exit;
}

$email = $_SESSION['email'];

try {   // ça démarre une transaction SQL.
        // toutes les requêtes suivantes seront validées ensemble
        // avec COMMIT ou annulées avec ROLLBACK en cas d'erreur.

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
    $idPurchase = $pdo->lastInsertId(); // Récupère l'identifiant du dernier achat créé.
                                        // Cet id servira à relier les films à cet achat.
    // Puis on prépare la requête qui récupère tous les films
    // présents dans le panier de l'utilisateur.                                   
    $requestCart = $pdo->prepare("
        SELECT id_movie
        FROM cart
        WHERE email = ?
    ");
    $requestCart->execute([
        $email
    ]);

    $movies = $requestCart->fetchAll(PDO::FETCH_ASSOC);// On récupère tous les résultats sous forme de tableau associatif.
    // exemple :
    // [
    //     ['id_movie' => 1],
    //     ['id_movie' => 5],
    //     ['id_movie' => 8]
    // ]

    // Prépare la requête qui va créer le lien
    // entre un film et un achat.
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
    foreach ($movies as $movie) {   // Pour chaque film,
        $requestMovie->execute([    // crée une ligne dans la table is_in_purchase.
                                    // On associe le film à l'achat créé précédemment.
            $movie['id_movie'],
            $idPurchase
        ]);
    }

    // prépare la suppression du panier,
    // Une fois que l'achat est effectué.
    $requestDelete = $pdo->prepare("
        DELETE
        FROM cart
        WHERE email = ?
    ");
    $requestDelete->execute([
        $email
    ]);

    $pdo->commit(); // Valide définitivement toutes les modifications :
                    // - création de l'achat
                    // - ajout des films dans l'achat
                    // - suppression du panier

    header(                         // Redirige l'utilisateur vers la page
                                    // de confirmation d'achat.
                                    // L'identifiant de l'achat est transmis dans l'URL.
        'Location: purchase_success.php?id='
        . $idPurchase
    );
    exit;   // Arrête le script après la redirection.
} 

catch (PDOException $error) {   // Capture toute erreur liée à la base de données.
    $pdo->rollBack();       // Annule toutes les requêtes exécutées
                            // depuis le début de la transaction.
                            // Aucune modification n'est enregistrée.
    die(                        // Affiche le message d'erreur
                                // et arrête l'exécution du script.
        "Purchase error : "
        . $error->getMessage()
    );
}