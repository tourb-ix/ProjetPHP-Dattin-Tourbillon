<?php

session_start();

require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/database/database.php';

$links_css = ['/movie/movie.css', '/common/common.css'];

include ROOT_PATH . '/common/header.php';

/******************************************************************
 *                RECUPERATION DE L'ID DU FILM
 ******************************************************************/

$idMovie = (int)($_GET['id'] ?? 0);

if ($idMovie <= 0) {

    die('Movie not found');
}

/******************************************************************
 *                    INFORMATIONS DU FILM
 ******************************************************************/

$requestMovie = $pdo->prepare("
    SELECT *
    FROM movie
    WHERE id_movie = ?
");

$requestMovie->execute([
    $idMovie
]);

$movie = $requestMovie->fetch(PDO::FETCH_ASSOC);

if (!$movie) {

    die('Movie not found');
}

/******************************************************************
 *                      REALISATEURS
 ******************************************************************/

$requestDirectors = $pdo->prepare("
    SELECT
        d.firstname,
        d.lastname
    FROM director d

    JOIN realise r
        ON d.id_director = r.id_director

    WHERE r.id_movie = ?
");

$requestDirectors->execute([
    $idMovie
]);

$directors = $requestDirectors->fetchAll(PDO::FETCH_ASSOC);

/******************************************************************
 *                         ACTEURS
 ******************************************************************/

$requestActors = $pdo->prepare("
    SELECT
        a.firstname,
        a.lastname
    FROM actor a

    JOIN play p
        ON a.id_actor = p.id_actor

    WHERE p.id_movie = ?
");

$requestActors->execute([
    $idMovie
]);

$actors = $requestActors->fetchAll(PDO::FETCH_ASSOC);

/******************************************************************
 *                        CATEGORIES
 ******************************************************************/

$requestCategories = $pdo->prepare("
    SELECT
        c.name
    FROM category c

    JOIN is_in_category ic
        ON c.id_category = ic.id_category

    WHERE ic.id_movie = ?
");

$requestCategories->execute([
    $idMovie
]);

$categories = $requestCategories->fetchAll(PDO::FETCH_ASSOC);

?>

<main>

    <div class="movie_page">

        <div class="movie_page_poster">

            <img
                src="../database/posters/<?= htmlspecialchars($movie['poster']) ?>"
                alt="<?= htmlspecialchars($movie['title']) ?>">

        </div>

        <div class="movie_page_info">

            <h1 class="main-title">

                <?= htmlspecialchars($movie['title']) ?>

            </h1>

            <p>

                <strong>Release year :</strong>

                <?= date(
                    'Y',
                    strtotime($movie['release_date'])
                ) ?>

            </p>

            <p>

                <strong>Duration :</strong>

                <?= htmlspecialchars($movie['duration']) ?>

            </p>

            <p>

                <strong>Price :</strong>

                <?= htmlspecialchars($movie['price']) ?> €

            </p>

            <br>

            <h2>Director(s)</h2>

            <?php foreach ($directors as $director): ?>

                <p>

                    <?= htmlspecialchars(
                        $director['firstname']
                        . ' '
                        . $director['lastname']
                    ) ?>

                </p>

            <?php endforeach; ?>

            <br>

            <h2>Actor(s)</h2>

            <?php foreach ($actors as $actor): ?>

                <p>

                    <?= htmlspecialchars(
                        $actor['firstname']
                        . ' '
                        . $actor['lastname']
                    ) ?>

                </p>

            <?php endforeach; ?>

            <br>

            <h2>Category(ies)</h2>

            <?php foreach ($categories as $category): ?>

                <p>

                    <?= htmlspecialchars(
                        $category['name']
                    ) ?>

                </p>

            <?php endforeach; ?>

            <br>

            <h2>Synopsis</h2>

            <p>

                <?= nl2br(
                    htmlspecialchars(
                        $movie['synopsis']
                    )
                ) ?>

            </p>

            <br>

            <a
                class="movie_button"
                href="../cart/add_to_cart.php?id=<?= $movie['id_movie'] ?>">

                Add to Cart

            </a>

        </div>

    </div>

</main>

<?php include ROOT_PATH . '/common/footer.php'; ?>