<?php
session_start();
$links_css = ['/homepage/homepage.css', '/common/common.css'];
$links_js = ['/homepage/homepage.js', '/common/common.js'];
require_once __DIR__ . '/../config.php';
include ROOT_PATH . '/common/header.php';

if(isset($_SESSION['message_admin'])){
    $message_admin=$_SESSION['message_admin'];
    unset($_SESSION['message_admin']);
}
else{
    $message_admin='';
}

/******************************************************************
 *                  CONNEXION A LA BASE DE DONNEES                *
 ******************************************************************/

$pdo = new PDO( 
    "mysql:host=localhost;dbname=imdbco;charset=utf8",
    "root",
    ""
);

// Active le mode exception pour les erreurs SQL
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


/******************************************************************
 *              RECUPERATION DE FILMS ALEATOIRES                  *
 ******************************************************************/

$requestMovies = $pdo->query("
    SELECT
        id_movie,
        title,
        synopsis,
        release_date,
        poster
    FROM movie
    ORDER BY RAND()
    LIMIT 5
");

$movies = $requestMovies->fetchAll(PDO::FETCH_ASSOC); // récupère les 5 films sous forme de tableau associatif

?>

<main>

    <h1 class="main-title">
        Welcome to IMDBCO
        
        <?php if (!empty($_SESSION['username'])): ?>
            <span class="welcome-user">
                <?= htmlspecialchars($_SESSION['username']) ?>
            </span>
            <p class="success_message">
                <?= htmlspecialchars($message_admin) ?>
            </p>
        <?php endif; ?>
    </h1>

    <div class="carousel">

        <button class="carousel-btn prev">&#10094;</button>

        <div class="carousel-slides">

            <?php
            $firstMovie = $movies[0]; // Récupère le premier film
            $lastMovie = $movies[count($movies) - 1]; // Récupère le dernier film

            function displayMovieSlide($movie)
            { //Fonction qui affiche une slide complète
                $shortSynopsis = mb_substr($movie['synopsis'], 0, 140); // Conserve seulement les 140 premiers caractères du synopsis

                if (mb_strlen($movie['synopsis']) > 140) {  // Si le synopsis dépasse 140 caractères 
                    $shortSynopsis .= '...';                //alors, ajoute des "..."
                }
            ?>

                <div class="slide">

                    <a href="/movie/movie.php?id=<?= $movie['id_movie'] ?>">
                        <img src="../database/posters/<?= htmlspecialchars($movie['poster']) ?>"
                             alt="<?= htmlspecialchars($movie['title']) ?>">
                    </a>

                    <div class="slide-content">

                        <h2><?= htmlspecialchars($movie['title']) ?></h2>

                        <div class="movie-meta">
                            <span class="meta-label">Release :</span>
                            <span class="meta-value">
                                <?= date('Y', strtotime($movie['release_date'])) ?>
                            </span>
                        </div>

                        <div class="movie-description">

                            <h3>Synopsis</h3>

                            <p class="synopsis">
                                <?= htmlspecialchars($shortSynopsis) ?>
                            </p>

                        </div>

                    </div>

                </div>

            <?php
            }

            displayMovieSlide($lastMovie);  // ajoute une copie du dernier film au début pour le carrousel infini

            foreach ($movies as $movie) {   // affichage du vrai film
                displayMovieSlide($movie);
            }

            displayMovieSlide($firstMovie); // ajoute une copie du premier film à la fin pour le carrousel infini
            ?>

        </div>

        <button class="carousel-btn next">&#10095;</button>

    </div>


</main>

<?php include ROOT_PATH . '/common/footer.php'; ?>