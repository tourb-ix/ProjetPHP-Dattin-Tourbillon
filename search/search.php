<?php
session_start();
require_once __DIR__ . '/../config.php';

$links_css = ['/search/search.css', '/common/common.css'];
$links_js = ['/search/search.js', '/common/common.js'];

include ROOT_PATH . '/common/header.php';

/******************************************************************
 *               CONNEXION A LA BASE DE DONNEES
 ******************************************************************/

$pdo = new PDO(
    "mysql:host=localhost;dbname=imdbco;charset=utf8",
    "root",
    ""
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/******************************************************************
 *               LISTE DES CATEGORIES
 ******************************************************************/

// récupère toutes les catégories enregistrées dans la base.
// elles serviront à remplir le menu déroulant "Category"
// du formulaire de recherche.
$categories = $pdo->query("
    SELECT *
    FROM category
    ORDER BY name
")->fetchAll(PDO::FETCH_ASSOC);

/******************************************************************
 *               RECHERCHE
 ******************************************************************/

// définition des variables pour éviter les erreurs
// lors du chargement de la page avant recherche
$title = '';
$actor = '';
$director = '';
$year = '';
$selected_category = 0;
$sort = 'title';

$movies = []; // Tableau qui contiendra les films trouvés.

if (isset($_GET['search'])) {  //Exécute la recherche seulement si l'utilisateur clique sur Search.

    /**************************************************************
     *                   SECURISATION DES ENTREES                *
     **************************************************************/

    $title = trim($_GET['title'] ?? '');    // Récupère le titre saisi.
                                            // trim() supprime les espaces inutiles au début et à la fin.                                        
    $actor = trim($_GET['actor'] ?? '');
    $director = trim($_GET['director'] ?? '');
    $year = trim($_GET['year'] ?? '');
    $selected_category = (int)($_GET['category'] ?? '0');   // Convertit la catégorie en entier.
                                                            // évite les valeurs non numériques.
    $sort = trim($_GET['sort'] ?? '');  // récupère le type de tri choisi.

    /* Validation de l'année */

    if (!empty($year) && !preg_match('/^\d{4}$/', $year)) { // Vérifie que l'année contient exactement 4 chiffres.
                                                            // Si la valeur est invalide, on l'ignore.

        $year = '';
    }

    /* Validation du tri */

    $allowedSorts = [ // liste des tris autorisés.
        'title',
        'year_desc',
        'year_asc',
        'price_asc',
        'price_desc'
    ];

    if (!in_array($sort, $allowedSorts, true)) { // Empêche l'utilisation d'une valeur de tri non prévue.

        $sort = 'title';
    }
    // Puis on sélectionne les films et
    // "DISTINCT" évite les doublons causés par les jointures.
    $sql = "
        SELECT DISTINCT
            m.*
        FROM movie m

        LEFT JOIN play p
            ON m.id_movie = p.id_movie

        LEFT JOIN actor a
            ON p.id_actor = a.id_actor

        LEFT JOIN realise r
            ON m.id_movie = r.id_movie

        LEFT JOIN director d
            ON r.id_director = d.id_director

        LEFT JOIN is_in_category ic
            ON m.id_movie = ic.id_movie

        WHERE 1=1
    ";

    $params = []; // Tableau des valeurs envoyées à la requête préparée.

    /**************** TITLE ****************/

    if (!empty($title)) {   // Filtre sur le titre du film.
                            // Le LIKE permet une recherche partielle.

        $sql .= "
            AND m.title LIKE ?
        ";

        $params[] = '%' . $title . '%';
    }

    /**************** CATEGORY ****************/

    if (!empty($selected_category)) { // Filtre sur la catégorie sélectionnée.

        $sql .= "
            AND ic.id_category = ?
        ";

        $params[] = $selected_category;
    }

    /**************** ACTOR ****************/

    if (!empty($actor)) {   // Recherche flexible de l'acteur :
                            // prénom seul, nom seul, prénom+nom ou nom+prénom.

        $sql .= "
        AND (
            a.firstname LIKE ?
            OR a.lastname LIKE ?
            OR CONCAT(a.firstname, ' ', a.lastname) LIKE ?
            OR CONCAT(a.lastname, ' ', a.firstname) LIKE ?
        )
    ";

        $params[] = '%' . $actor . '%';
        $params[] = '%' . $actor . '%';
        $params[] = '%' . $actor . '%';
        $params[] = '%' . $actor . '%';
    }

    /**************** DIRECTOR ****************/

    if (!empty($director)) {    // Recherche flexible du directeur :
                                // prénom seul, nom seul, prénom+nom ou nom+prénom.

        $sql .= "
        AND (
            d.firstname LIKE ?
            OR d.lastname LIKE ?
            OR CONCAT(d.firstname, ' ', d.lastname) LIKE ?
            OR CONCAT(d.lastname, ' ', d.firstname) LIKE ?
        )
    ";

        $params[] = '%' . $director . '%';
        $params[] = '%' . $director . '%';
        $params[] = '%' . $director . '%';
        $params[] = '%' . $director . '%';
    }

    /**************** YEAR ****************/

    if (!empty($year)) { // Filtre de l'année de sortie du film.

        $sql .= "
            AND YEAR(m.release_date) = ?
        ";

        $params[] = $year;
    }


    switch ($sort) { // Ajoute l'ordre de tri choisi par l'utilisateur.

        case 'year_desc':
            $sql .= " ORDER BY m.release_date DESC ";
            break;

        case 'year_asc':
            $sql .= " ORDER BY m.release_date ASC ";
            break;

        case 'price_asc':
            $sql .= " ORDER BY m.price ASC ";
            break;

        case 'price_desc':
            $sql .= " ORDER BY m.price DESC ";
            break;

        default:
            $sql .= " ORDER BY m.title ASC ";
    }

    $request = $pdo->prepare($sql); // Prépare la requête SQL.

    $request->execute($params); // Execute la requête SQL.

    $movies = $request->fetchAll(PDO::FETCH_ASSOC); // Récupère tous les films trouvés
                                                    // sous forme de tableau.
}

?>

<main>

    <h1 class='main-title'>Search</h1>


    <form method="GET" class="search_form"><!--     Formulaire du moteur de recherche.
                                                    et method="GET" donc les critères seront dans l'URL -->

        <input
            type="text"
            name="title"
            placeholder="Movie"
            value="<?= htmlspecialchars($title ?? '') ?>"> <!-- protège contre l'injection de HTML
                                                                lors du réaffichage du contenu saisi.-->

        <select name="category">

            <option value="">Category</option>

            <?php foreach ($categories as $category): ?>

                <option value="<?= $category['id_category'] ?>"
                    <?= ($selected_category == $category['id_category']) ? 'selected' : '' ?>>

                    <?= htmlspecialchars($category['name']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <select name="sort">

            <option value="title">Title A-Z</option>

            <option value="year_desc">Newest</option>

            <option value="year_asc">Oldest</option>

            <option value="price_asc">Lowest Price</option>

            <option value="price_desc">Highest Price</option>

        </select>

        <input
            type="text"
            name="actor"
            placeholder="Actor"
            value="<?= htmlspecialchars($actor ?? '') ?>">

        <input
            type="text"
            name="director"
            placeholder="Director"
            value="<?= htmlspecialchars($director ?? '') ?>">

        <input
            type="number"
            name="year"
            placeholder="Year"
            value="<?= htmlspecialchars($year ?? '') ?>">

        <button type="submit" name="search">

            Search

        </button>

    </form>


    <br>
    <div class="results_section">
        <h2>

            Results
            (<?= count($movies) ?>) <!--pour compter le nombre de résultats -->

        </h2>

        <?php if (isset($_GET['search']) && empty($movies)): ?> <!--Si l'utilisateur a effectué une recherche
                                                                    mais qu'aucun film ne correspond aux critères,
                                                                    un message est affiché.-->
            <p>No movie found.</p>

        <?php endif; ?>

        <?php if (!empty($movies)): ?> <!--sinon, si movies n'est pas vide-->

            <div class="search_results">

                <?php foreach ($movies as $movie): //parcourt de tous les résultats



                    /* Catégories */

                    // Prépare une requête permettant de récupérer
                    // toutes les catégories associées au film courant.
                    $requestCategories = $pdo->prepare("
        SELECT c.name
        FROM category c
        JOIN is_in_category ic
            ON c.id_category = ic.id_category
        WHERE ic.id_movie = ?
    ");

                    $requestCategories->execute([ // Exécute la requête avec l'identifiant du film.
                        $movie['id_movie']
                    ]);

                    $categoriesMovie = $requestCategories->fetchAll(PDO::FETCH_COLUMN); 
                    // Récupère les catégories sous forme de tableau.

                    /* Réalisateurs */

                    $requestDirectors = $pdo->prepare("
        SELECT CONCAT(d.firstname, ' ', d.lastname)
        FROM director d
        JOIN realise r
            ON d.id_director = r.id_director
        WHERE r.id_movie = ?
    ");

                    $requestDirectors->execute([
                        $movie['id_movie']
                    ]);

                    $directorsMovie = $requestDirectors->fetchAll(PDO::FETCH_COLUMN);

                    /* Acteurs */

                    $requestActors = $pdo->prepare("
        SELECT CONCAT(a.firstname, ' ', a.lastname)
        FROM actor a
        JOIN play p
            ON a.id_actor = p.id_actor
        WHERE p.id_movie = ?
    ");

                    $requestActors->execute([
                        $movie['id_movie']
                    ]);

                    $actorsMovie = $requestActors->fetchAll(PDO::FETCH_COLUMN);

                ?>

                    <div class="movie_result">

                        <a
                            class="movie_result_poster"
                            href="../movie/movie.php?id=<?= $movie['id_movie'] ?>">

                            <img
                                src="../database/posters/<?= htmlspecialchars($movie['poster']) ?>"
                                alt="<?= htmlspecialchars($movie['title']) ?>">

                        </a>

                        <div class="movie_result_info"> 

                            <h3>

                                <a href="../movie/movie.php?id=<?= $movie['id_movie'] ?>">

                                    <?= htmlspecialchars($movie['title']) ?>

                                </a>

                                (<?= date('Y', strtotime($movie['release_date'])) ?>)

                            </h3>

                            <p>

                                <strong>Director(s):</strong>

                                <?= htmlspecialchars(
                                    implode(', ', $directorsMovie) // pour séparer le tableau de réalisateurs par des virgules si ils sont plusieurs
                                ) ?>

                            </p>

                            <p>

                                <strong>Actor(s):</strong>

                                <?= htmlspecialchars(
                                    implode(', ', $actorsMovie)
                                ) ?>

                            </p>

                            <p>

                                <strong>Category(ies):</strong>

                                <?= htmlspecialchars(
                                    implode(', ', $categoriesMovie)
                                ) ?>

                            </p>

                            <p>

                                <?= htmlspecialchars($movie['duration']) ?>

                                -

                                <?= htmlspecialchars($movie['price']) ?> €

                            </p>

                            <div class="movie_actions">

    <a
        class="movie_button"
        href="../movie/movie.php?id=<?= $movie['id_movie'] ?>">

        View Movie

    </a>

    <a
        class="movie_button"
        href="../cart/add_to_cart.php?id=<?= $movie['id_movie'] ?>">

        Add to Cart

    </a>

</div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

</main>

<?php include ROOT_PATH . '/common/footer.php'; ?>