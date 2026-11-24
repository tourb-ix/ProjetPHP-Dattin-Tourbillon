<!-- Cette page sert à finaliser un achat.

Lorsque l'utilisateur clique sur "Confirm Purchase", 
cette page se lance et exécute plusieurs 
actions dans un ordre précis :

vérifie que l'utilisateur est connecté
crée une nouvelle commande dans la table purchase
récupère tous les films présents dans le panier (cart).
associe chaque film à cette commande dans la table is_in_purchase.
vide le panier.
valide définitivement les modifications dans la base de données.
redirige l'utilisateur vers la page de confirmation d'achat. -->

<?php

session_start();

require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/database/database.php';

$links_css = ['/cart/cart.css', '/common/common.css'];

include ROOT_PATH . '/common/header.php';



/*****************************************************************
*                  UTILISATEUR CONNECTE?                         *
******************************************************************/

if (!isset($_SESSION['email'])) {

    header('Location: ../login_register/register.php');
    exit;
}

$idPurchase = (int)($_GET['id'] ?? 0);

$request = $pdo->prepare("
    SELECT
        p.id_purchase,
        p.date_purchase,
        m.title,
        m.price
    FROM purchase p

    JOIN is_in_purchase ip
        ON p.id_purchase = ip.id_purchase

    JOIN movie m
        ON ip.id_movie = m.id_movie

    WHERE p.id_purchase = ?
");

$request->execute([
    $idPurchase
]);

$movies = $request->fetchAll(PDO::FETCH_ASSOC);

$total = 0;

foreach ($movies as $movie) {

    $total += $movie['price'];
}

?>

<main>

    <div class="purchase_ticket">

        <h1 class="ticket_title">
            Purchase Successful !
        </h1>

        <p class="order_number">
            Order #<?= $idPurchase ?>
        </p>

        <div class="ticket_separator"></div>

        <p>
            Date :
            <?= htmlspecialchars(
                $movies[0]['date_purchase'] ?? ''
            ) ?>
        </p>

        <div class="ticket_separator"></div>

        <?php foreach ($movies as $movie): ?>

            <div class="ticket_movie">

                <span>
                    <?= htmlspecialchars($movie['title']) ?>
                </span>

                <span>
                    <?= htmlspecialchars($movie['price']) ?> €
                </span>

            </div>

        <?php endforeach; ?>

        <div class="ticket_separator"></div>

        <h2 class="ticket_total">
            Total :
            <?= number_format($total, 2) ?> €
        </h2>

    </div>

</main>

<?php include ROOT_PATH . '/common/footer.php'; ?>