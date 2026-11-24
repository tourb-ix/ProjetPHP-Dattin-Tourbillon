<?php

session_start();

//Génération d'un token unique quiajoute un niveau de sécurité (empêche le vol de session)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$errorMessage = $_SESSION['error'] ?? null;
unset($_SESSION['error']);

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
    <?php if ($errorMessage): ?>
        <p class='error_message'>$error_message</p>
    <?php endif; ?>
    <div class="movie_page">

        <div class="movie_page_poster">

            <img src="../database/posters/<?= htmlspecialchars($movie['poster']) ?>"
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
            <div id='movie_page_button'>
                <a class="movie_button" href="../cart/add_to_cart.php?id=<?= $movie['id_movie'] ?>">
                    Add to Cart
                </a>
                <?php if(isset($_SESSION['email']) && $_SESSION['email']==='administrator@database.com'): ?>
                <a
                    class="movie_button"
                    href="../create_movie/create_movie.php?id=<?= $movie['id_movie'] ?>">

                    Modify movie

                </a>

                <button type="button" class="movie_button" onclick="document.getElementById('deleteModal').showModal()">
                    Delete Movie
                </button>
            </div>
            <dialog id="deleteModal">
                <form method="POST" action="./delete_movie.php">
                    <h3>Confirm Deletion</h3>
                    <p>Enter the administrator password to permanently delete <strong><?= htmlspecialchars($movie['title']) ?></strong> :</p>
                    
                    <input type="hidden" name="id_movie" value="<?= $movie['id_movie'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    
                    <div>
                        <input type="password" name="admin_password" placeholder="Admin password" required style="padding: 8px; width: 100%;">
                    </div>
                    
                    <div>
                        <button type="button" onclick="document.getElementById('deleteModal').close()">Cancel</button>
                        <button type="submit">Confirm Delete</button>
                    </div>
                </form>
            </dialog>
            <?php endif ?>
        </div>
    </div>
</main>

<?php include ROOT_PATH . '/common/footer.php'; ?>