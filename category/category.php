<!-- objectif : afficher tous les films appartenant à une catégorie donnée.

récupère l'identifiant de la catégorie dans l'URL (?id=...)
vérifie que la catégorie existe
récupère les informations de la catégorie.
récupère tous les films associés à cette catégorie grâce à la table de liaison is_in_category
affiche les films sous forme de vignettes cliquables
chaque vignette redirige vers la fiche détaillée du film (movie.php) -->

<?php

session_start();

require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/database/database.php';

$links_css = ['/category/category.css', '/common/common.css'];

include ROOT_PATH . '/common/header.php';

/******************************************************************
 *              RECUPERATION DE LA CATEGORIE
 ******************************************************************/

$idCategory = (int)($_GET['id'] ?? 0);

if ($idCategory <= 0) {

    die('Category not found');
}

/******************************************************************
 *              RECUPERATION DU NOM DE LA CATEGORIE
 ******************************************************************/

$requestCategory = $pdo->prepare("
    SELECT *
    FROM category
    WHERE id_category = ?
");

$requestCategory->execute([
    $idCategory
]);

$category = $requestCategory->fetch(PDO::FETCH_ASSOC);

if (!$category) {

    die('Category not found');
}

/******************************************************************
 *              RECUPERATION DES FILMS
 ******************************************************************/

$requestMovies = $pdo->prepare("
    SELECT
        m.*
    FROM movie m

    JOIN is_in_category ic
        ON m.id_movie = ic.id_movie

    WHERE ic.id_category = ?

    ORDER BY m.title
");

$requestMovies->execute([
    $idCategory
]);

$movies = $requestMovies->fetchAll(PDO::FETCH_ASSOC);

?>

<main>

    <h1 class="main-title">

        <?= htmlspecialchars($category['name']) ?>

    </h1>

    <?php if (empty($movies)): ?>

        <p>

            No movie found in this category.

        </p>

    <?php else: ?>

        <div class="movies_grid">

            <?php foreach ($movies as $movie): ?>

                <a
                    class="movie_thumbnail"
                    href="../movie/movie.php?id=<?= $movie['id_movie'] ?>">

                    <img
                        src="../database/posters/<?= htmlspecialchars($movie['poster']) ?>"
                        alt="<?= htmlspecialchars($movie['title']) ?>">

                    <p>

                        <?= htmlspecialchars($movie['title']) ?>

                    </p>

                </a>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<?php include ROOT_PATH . '/common/footer.php'; ?>