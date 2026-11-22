<!-- Cette page sert à:

Vérifier que l'utilisateur est connecté.
Récupérer les films présents dans son panier.
Calculer automatiquement le montant total.
Supprimer un film du panier si besoin
Lancer le processus d'achat. -->


<?php

session_start();    // démarre la session afin d'accéder aux informations
                    // de l'utilisateur connecté.

require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/database/database.php';

$links_css = ['/cart/cart.css', '/common/common.css'];
$links_js = ['/cart/cart.js', '/common/common.js'];

include ROOT_PATH . '/common/header.php';

/******************************************************************
*                  UTILISATEUR NON CONNECTE                       *
******************************************************************/

if (!isset($_SESSION['email'])) {   // vérifie qu'un utilisateur est connecté.
                                    // si aucun email n'est présent dans la session,
                                    // l'accès au panier n'est pas autorisé.
    header('Location: ../login_register/register.php'); // Redirection vers la page d'inscription.
    exit;
}

/******************************************************************
*            RECUPERATION DES DONNEES UTILISATEUR                 *
******************************************************************/

$email = $_SESSION['email'];

/******************************************************************
*                     RECUPERATION DU PANIER                      *
******************************************************************/

// On doit sélectionner tous les films contenus dans le panier de l'utilisateur.
// La table cart contient seulement l'email de l'utilisateur et l'identifiant du film.
// Donc une jointure avec movie est nécessaire pour récupérer toutes le film.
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

$movies = $request->fetchAll(PDO::FETCH_ASSOC); // récupère tous les films du panier
                                                // sous forme de tableau associatif.
$total = 0; // Initialise le total à zéro.


foreach ($movies as $movie) {   //pour tous les films du panier (on parcourt tous les films)
    $total += $movie['price'];  //on additionne le prix de chaque film
}

?>

<main>

    <h1 class="main-title">
        My Cart
    </h1>

    <div class="results_section">

        <h2>
            Movies (<?= count($movies) ?>)
        </h2>

        <?php if (empty($movies)): ?>
            <p>
                Your cart is empty.
            </p>
        <?php endif; ?>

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

                    <div class="movie_actions">

                        <a
                            class="movie_button"
                            href="remove_from_cart.php?id=<?= $movie['id_movie'] ?>">
                            Remove
                        </a>

                    </div>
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

        <a
            class="movie_button"
            href="confirm_purchase.php">
            Purchase
        </a>

    </div>

</main>

<?php include ROOT_PATH . '/common/footer.php'; ?>