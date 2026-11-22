<!-- Cette page sert à:

Vérifier les films présents dans le panier
Vérifier le prix de chaque film 
Vérifier le total de la commande 
Confirmer définitivement son achat.

Cette étape évite qu'un clic accidentel sur "Purchase" réalise l'achat dans cart.php-->

<?php

session_start();

require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/database/database.php';

$links_css = ['/cart/cart.css', '/common/common.css'];
$links_js = ['/cart/cart.js', '/common/common.js'];

include ROOT_PATH . '/common/header.php';

if (!isset($_SESSION['email'])) {
    header(
        'Location: purchase_success.php?id='
            . $idPurchase
    );
    exit;
}

$email = $_SESSION['email'];

/******************************************************************
*                     RECUPERATION DU PANIER                      *
******************************************************************/

$request = $pdo->prepare("
    SELECT
        m.*
    FROM movie m

    JOIN cart c
        ON m.id_movie = c.id_movie

    WHERE c.email = ?

    ORDER BY m.title
");

$request->execute([
    $email
]);

$movies = $request->fetchAll(PDO::FETCH_ASSOC);

/******************************************************************
*                       CALCUL DU TOTAL                           *
******************************************************************/

$total = 0;

foreach ($movies as $movie) {

    $total += $movie['price'];
}

?>


<main>

    <h1 class="main-title">
        Purchase Confirmation
    </h1>

    <?php if (empty($movies)): ?>
        <p>
            Your cart is empty.
        </p>
    <?php else: ?>

        <div class="search_results">

            <?php foreach ($movies as $movie): ?>

                <div class="movie_result">

                    <img
                        src="../database/posters/<?= htmlspecialchars($movie['poster']) ?>"
                        alt="<?= htmlspecialchars($movie['title']) ?>">

                    <div class="movie_result_info">

                        <h3>
                            <?= htmlspecialchars($movie['title']) ?>
                        </h3>
                        <p>
                            <?= htmlspecialchars($movie['price']) ?> €
                        </p>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

        <div class="cart_total">

            <h2>
                Total : <?= number_format($total, 2) ?> €
            </h2>

        </div>

        <div class="purchase_section">

            <a class="movie_button" href="process_purchase.php">
                Confirm Purchase
            </a>

        </div>

    <?php endif; ?>

</main>

<?php include ROOT_PATH . '/common/footer.php'; ?>