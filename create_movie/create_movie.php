<?php
require_once __DIR__ . '/../config.php';
include ROOT_PATH . '/common/header.php';


/******************************************************************
 *               CONNEXION A LA BASE DE DONNEES                   *
 ******************************************************************/

$pdo = new PDO(
    "mysql:host=localhost;dbname=imdbco;charset=utf8",
    "root",
    ""
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


/******************************************************************
 *      RECUPERATION DES DONNEES NECESSAIRES AU FORMULAIRE        *
 ******************************************************************/

// Liste des catégories pour les menus déroulants
$categories = $pdo->query("
    SELECT *
    FROM category
    ORDER BY name
")->fetchAll(PDO::FETCH_ASSOC);


// Liste des acteurs existants pour l'auto-complétion
$actors = $pdo->query("
    SELECT *
    FROM actor
    ORDER BY lastname
")->fetchAll(PDO::FETCH_ASSOC);


// Liste des réalisateurs existants pour l'auto-complétion
$directors = $pdo->query("
    SELECT *
    FROM director
    ORDER BY lastname
")->fetchAll(PDO::FETCH_ASSOC);



/******************************************************************
 *                   TRAITEMENT DU FORMULAIRE                     *
 ******************************************************************/

if (isset($_POST['createMovie'])) {

    $errors = [];

    /* Vérifie qu'il y a au moins un acteur */

    $actorFound = false;

    foreach ($_POST['actor_firstname'] as $key => $firstname) {

        if (
            !empty(trim($firstname))
            && !empty(trim($_POST['actor_lastname'][$key]))
        ) {
            $actorFound = true;
            break;
        }
    }

    if (!$actorFound) {
        $errors[] = "Le film doit avoir au moins un acteur.";
    }


    /* Vérifie qu'il y a au moins un réalisateur */

    $directorFound = false;

    foreach ($_POST['director_firstname'] as $key => $firstname) {

        if (
            !empty(trim($firstname))
            && !empty(trim($_POST['director_lastname'][$key]))
        ) {
            $directorFound = true;
            break;
        }
    }

    if (!$directorFound) {
        $errors[] = "Le film doit avoir au moins un réalisateur.";
    }


    /* S'il y a des erreurs on les affiche */

    if (!empty($errors)) {

        foreach ($errors as $error) {

            echo "<p style='color:red;'>$error</p>";
        }
    } else {

        /**************************************************************
         *                     UPLOAD DU POSTER                       *
         **************************************************************/

        $posterName = '';

        if (isset($_FILES['poster']) && $_FILES['poster']['error'] === 0) {
            $extension = strtolower(
                pathinfo(
                    $_FILES['poster']['name'],
                    PATHINFO_EXTENSION
                )
            );

            if ($extension !== 'jpg' && $extension !== 'jpeg') {
                $errors[] = "Le poster doit être un fichier JPG.";
            } else {
                $posterName = uniqid('poster_') . '.' . $extension;

                move_uploaded_file(
                    $_FILES['poster']['tmp_name'],
                    __DIR__ . '/posters/' . $posterName
                );
            }
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "<p style='color:red;'>$error</p>";
            }
        } else {
            /**************************************************************
             *                    INSERTION DU FILM                       *
             **************************************************************/

            $requestMovie = $pdo->prepare("
        INSERT INTO movie
        (
            title,
            synopsis,
            release_date,
            duration,
            price,
            last_modification,
            poster
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            NOW(),
            ?
        )
    ");

            $requestMovie->execute([
                $_POST['title'],
                $_POST['synopsis'],
                $_POST['release_date'],
                $_POST['duration'],
                $_POST['price'],
                $posterName
            ]);



            // Récupération de l'id du film créé
            $idMovie = $pdo->lastInsertId();



            /**************************************************************
             *                        ACTEURS                             *
             **************************************************************/


            foreach ($_POST['actor_firstname'] as $key => $firstname) {

                $lastname = $_POST['actor_lastname'][$key];
                $birthdate = $_POST['actor_birthdate'][$key];

                if (empty($firstname) || empty($lastname)) {
                    continue;
                }

                /* Vérifie si l'acteur existe déjà */

                $checkActor = $pdo->prepare("
            SELECT id_actor
            FROM actor
            WHERE firstname = ?
            AND lastname = ?
        ");

                $checkActor->execute([
                    $firstname,
                    $lastname
                ]);

                $actor = $checkActor->fetch();


                /* Si l'acteur n'existe pas, on l'insère dans la table actor */

                if (!$actor) {

                    $insertActor = $pdo->prepare("
                INSERT INTO actor
                (
                    firstname,
                    lastname,
                    birth_date
                )
                VALUES
                (
                    ?,
                    ?,
                    ?
                )
            ");

                    $insertActor->execute([
                        $firstname,
                        $lastname,
                        $birthdate
                    ]);

                    $idActor = $pdo->lastInsertId();
                } else {
                    $idActor = $actor['id_actor'];
                }


                /* Liaison film / acteur */

                $linkActor = $pdo->prepare("
            INSERT INTO play
            VALUES
            (?,?)
        ");

                $linkActor->execute([
                    $idMovie,
                    $idActor
                ]);
            }



            /**************************************************************
             *                        REALISATEURS                        *
             **************************************************************/

            foreach ($_POST['director_firstname'] as $key => $firstname) {

                $lastname = $_POST['director_lastname'][$key];
                $birthdate = $_POST['director_birthdate'][$key];

                if (empty($firstname) || empty($lastname)) {
                    continue;
                }


                /* Vérifie si le réalisateur existe déjà */

                $checkDirector = $pdo->prepare("
            SELECT id_director
            FROM director
            WHERE firstname = ?
            AND lastname = ?
        ");

                $checkDirector->execute([
                    $firstname,
                    $lastname
                ]);

                $director = $checkDirector->fetch();


                /* Création si inexistant */

                if (!$director) {

                    $insertDirector = $pdo->prepare("
                INSERT INTO director
                (
                    firstname,
                    lastname,
                    birth_date
                )
                VALUES
                (
                    ?,
                    ?,
                    ?
                )
            ");

                    $insertDirector->execute([
                        $firstname,
                        $lastname,
                        $birthdate
                    ]);

                    $idDirector = $pdo->lastInsertId();
                } else {
                    $idDirector = $director['id_director'];
                }


                /* Liaison film / réalisateur */

                $linkDirector = $pdo->prepare("
            INSERT INTO realise
            VALUES
            (?,?)
        ");

                $linkDirector->execute([
                    $idMovie,
                    $idDirector
                ]);
            }



            /**************************************************************
             *                        CATEGORIES                          * 
             **************************************************************/
            foreach ($_POST['categories'] as $idCategory) {

                $requestCategory = $pdo->prepare("
            INSERT INTO is_in_category
            VALUES
            (?,?)git 
        ");

                $requestCategory->execute([
                    $idMovie,
                    $idCategory
                ]);
            }
        }
    }

    echo "<h2>Film ajouté avec succès !</h2>";
}
?>

<main>

    <h1>Créer un film</h1>

    <form method="POST" enctype="multipart/form-data">


        <!--Movie-->
        <p class="form_section">Movie</p>

        <input type="text" name="title" placeholder="Title" required>

        <textarea name="synopsis" placeholder="Synopsis"></textarea>

        <input type="date" name="release_date" required>

        <input type="time" name="duration" required>

        <input type="number" step="0.01" name="price" placeholder="Price" required>

        <input type="file" name="poster" accept=".jpg,.jpeg" required>


        <!--Actors-->
        <p class="form_section">Actors</p>

        <div id="actors">
            <div>

                <input type="text" name="actor_firstname[]" list="actorsList" placeholder="Firstname">

                <input type="text" name="actor_lastname[]" placeholder="Lastname">

                <input type="date" name="actor_birthdate[]">

            </div>
        </div>

        <button type="button" onclick="addActor()">
            Add an Actor
        </button>


        <!--Directors-->
        <p class="form_section">Directors</p>

        <div id="directors">
            <div>

                <input type="text" name="director_firstname[]" list="directorsList" placeholder="Firstname">

                <input type="text" name="director_lastname[]" placeholder="Lastname">

                <input type="date" name="director_birthdate[]">

            </div>
        </div>

        <button type="button" onclick="addDirector()">
            Add a Director
        </button>


        <!--Categories-->
        <p class="form_section">Categories</p>

        <?php for ($i = 1; $i <= 3; $i++): ?>

            <select name="categories[]">

                <?php foreach ($categories as $category): ?>

                    <option value="<?= $category['id_category'] ?>">

                        <?= $category['name'] ?>

                    </option>

                <?php endforeach; ?>

            </select>


        <?php endfor; ?>

        <input type="submit" name="createMovie" value="Create a Film">

    </form>


    <!--AUTO-COMPLETION-->

    <datalist id="actorsList">

        <?php foreach ($actors as $actor): ?>

            <option value="<?= $actor['firstname']; ?>">

            <?php endforeach; ?>

    </datalist>

    <datalist id="directorsList">

        <?php foreach ($directors as $director): ?>

            <option value="<?= $director['firstname']; ?>">

            <?php endforeach; ?>

    </datalist>


    <!--Ajouter plusieurs acteurs et ou réalisateurs-->

    <script>
        function addActor() {
            let div = document.createElement("div");

            div.innerHTML = `
        
        <input type="text"
               name="actor_firstname[]"
               list="actorsList"
               placeholder="Firstname">

        <input type="text"
               name="actor_lastname[]"
               placeholder="Lastname">

        <input type="date"
               name="actor_birthdate[]">
    `;

            document
                .getElementById("actors")
                .appendChild(div);
        }


        function addDirector() {
            let div = document.createElement("div");

            div.innerHTML = `
        

        <input type="text"
               name="director_firstname[]"
               list="directorsList"
               placeholder="Firstname">

        <input type="text"
               name="director_lastname[]"
               placeholder="Lastname">

        <input type="date"
               name="director_birthdate[]">
    `;

            document
                .getElementById("directors")
                .appendChild(div);
        }
    </script>
</main>

<?php include ROOT_PATH . '/common/footer.php'; ?>