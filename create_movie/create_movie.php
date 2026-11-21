<?php
session_start();
require_once __DIR__ . '/../config.php';
include ROOT_PATH . '/common/header.php';

//links.....


/******************************************************************
 *               CONNEXION A LA BASE DE DONNEES                   *
 ******************************************************************/

$pdo = new PDO( // Création d'un objet PDO (interface PHP permettant de communiquer avec une base de données)
    "mysql:host=localhost;dbname=imdbco;charset=utf8",  // Chaîne de connexion :
    // mysql -> on utilise le serveur MySQL
    // host=localhost   -> le serveur MySQL est sur cette machine
    // dbname=imdbco    -> nom de la base de données à utiliser
    // charset=utf8     -> encodage UTF-8 pour gérer les accents et caractères spéciaux
    "root", // Nom de l'utilisateur MySQL
    ""      // Il n'y a pas de mot de passe
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  // Configuration du mode de gestion des erreurs de PDO
                                                                // ATTR_ERRMODE indique que l'on souhaite modifier la façon
                                                                // dont PDO réagit lorsqu'une erreur se produit
                                                                // ERRMODE_EXCEPTION signifie que PDO lancera une exception
                                                                // (erreur PHP contrôlable avec try/catch) en cas de problème

/******************************************************************
 *      RECUPERATION DES DONNEES NECESSAIRES AU FORMULAIRE        *
 ******************************************************************/

// Liste des catégories pour les menus déroulants
$categories = $pdo->query(" 
    SELECT *
    FROM category
    ORDER BY name
")
    ->fetchAll(PDO::FETCH_ASSOC);


// $categories = $pdo->query("---------Exécute une requête SQL pour récupérer toutes les catégories 
//                                     (la flèche simple est un opérateur d'objet servant à agir sur une instance de classe)
//     SELECT *------------------------Sélectionne toutes les colonnes de la table category
//     FROM category-------------------Depuis la table category
//     ORDER BY name-------------------Trie les catégories par ordre alphabétique sur le nom
// ")----------------------------------Exécute la requête SQL
// ->fetchAll(PDO::FETCH_ASSOC);-------Récupère tous les résultats sous forme d'un tableau associatif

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

if (isset($_POST['createMovie'])) { // Vérifie que le bouton "Créer le film" a été cliqué

    $errors = []; // Création d'un tableau qui contiendra les erreurs éventuelles

    //on normalise les données pour simplifier le code 
    //et on pré-assemble les chaînes de caractère pour les utiliser
    $title = trim($_POST['title']);
    $synopsis = trim($_POST['synopsis']);
    $release_date = trim($_POST['release_date']);
    $duration = trim($_POST['duration']);
    $price = trim($_POST['price']);

    if (!is_numeric($price) || $price < 0) {    //vérification que le prix est valide en chiffre(s) et positif.
        //Cela empêche aussi qu'un prix invalide soit injecté 
        //si quelqu'un contourne le formulaire HTML  
        $errors[] = "Invalid price.";
    }

    if (strtotime($release_date) === false) {   //vérification que la date est valide . 
        //Cela empêche qu'une date invalide soit injectée 
        //si quelqu'un contourne le formulaire HTML 
        $errors[] = "Invalid release date.";
    }



    /* Vérifie qu'il y a au moins un acteur */

    $actorFound = false; // Variable servant à savoir si un acteur valide a été trouvé

    foreach ($_POST['actor_firstname'] as $key => $firstname) { // Parcourt tous les prénoms d'acteurs saisis dans le formulaire

        if (
            !empty(trim($firstname)) // Vérifie que le prénom n'est pas vide
            && !empty(trim($_POST['actor_lastname'][$key])) // et que le nom correspondant n'est pas vide
        ) {
            $actorFound = true; // Un acteur valide a été trouvé
            break; // On quitte la boucle inutile de continuer
        }
    }

    if (!$actorFound) {  // Si aucun acteur valide n'a été trouvé
        $errors[] = "The Movie must have one actor at least!"; // Ajoute un message d'erreur au tableau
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
        $errors[] = "The Movie must have one director at least!.";
    }


    /* S'il y a des erreurs on les affiche */

    if (!empty($errors)) { // Vérifie si le tableau d'erreurs contient au moins une erreur

        foreach ($errors as $error) { // Parcourt toutes les erreurs
            echo "<p style='color:red;'>"
                . htmlspecialchars(    // on veut éviter qu'un utilisateur malveillant remplace le message d'erreur par un script protection XXS.
                    $error,          // texte à protéger
                    ENT_QUOTES,      // protège aussi les apostrophes et guillemets
                    'UTF-8'          // encodage du site
                )
                . "</p>";
        }
    } else {

        /**************************************************************
         *                     UPLOAD DU POSTER                       *
         **************************************************************/

        $posterName = '';   // Variable qui contiendra le nom du fichier image

        if (isset($_FILES['poster']) && $_FILES['poster']['error'] === 0) { // Vérifie qu'un fichier a bien été envoyé sans erreur et qu'il s'appelle 'poster'
            $extension = strtolower(  // Récupère l'extension du fichier et la convertit en minuscules
                pathinfo( // pathinfo permet de récupérer les informations du fichier
                    $_FILES['poster']['name'], // Nom du fichier envoyé
                    PATHINFO_EXTENSION // On demande uniquement l'extension
                )
            );

            //SECURISTATION DES FICHIERS IMAGE UPLOADE PAR LES UTILISATEURS:
            //**************************************************************

            $finfo = finfo_open(FILEINFO_MIME_TYPE); // Vérifie le véritable type du fichier (et non uniquement son extension)

            $mime = finfo_file( // Analyse le contenu réel du fichier temporaire créé par PHP lors de l'upload
                $finfo, // Ressource utilisée pour l'analyse
                $_FILES['poster']['tmp_name'] // Chemin du fichier temporaire uploadé
            );

            if ($_FILES['poster']['size'] > 5 * 1024 * 1024) {  //Refuse les images de plus de 5 Mo
                $errors[] = "Poster too large (5 MB max).";     //Évite qu'un utilisateur malveillant ou non 
            }                                                   //remplisse ton disque avec des fichiers énormes

            if (
                ($extension !== 'jpg' && $extension !== 'jpeg') // Si l'extension n'est ni jpg ni jpeg
                || $mime !== 'image/jpeg' // OU si le type réel n'est pas image/jpeg
            ) {
                $errors[] = "The Poster must be a JPG File!"; // Ajoute une erreur

            } else {
                $posterName = uniqid('poster_') . '.' . $extension; // Génère un nom unique pour éviter les doublons
            }
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "<p style='color:red;'>"
                    . htmlspecialchars(
                        $error,
                        ENT_QUOTES,
                        'UTF-8'
                    )
                    . "</p>";
            }
        } else {
            // Préparation d'une requête SQL qui va rechercher un film
            // ayant le même titre ET la même date de sortie
            $checkMovie = $pdo->prepare("
                SELECT id_movie
                FROM movie
                WHERE title = ?
                AND release_date = ?
                ");

            $checkMovie->execute([ // Exécute la requête préparée
                $title, // Supprime les espaces éventuels avant et après le titre
                $release_date // Date de sortie saisie dans le formulaire
            ]);

            if ($checkMovie->fetch()) {     // fetch() récupère la première ligne trouvée
                // Si un film existe déjà avec ce titre et cette date,
                // la condition sera vraie
                $errors[] = "This film already exists in the Database!"; // Ajoute un message d'erreur dans le tableau des erreurs
            }

            if (!empty($errors)) { // Vérifie si le tableau contient au moins une erreur

                foreach ($errors as $error) { // Parcourt toutes les erreurs enregistrées
                    echo "<p style='color:red;'>"
                        . htmlspecialchars(
                            $error,
                            ENT_QUOTES,
                            'UTF-8'
                        )
                        . "</p>";
                }
            } else {

                /**************************************************************
                 *                    INSERTION DU FILM                       *
                 **************************************************************/

                try {   // Début du bloc try: tout le code placé ici sera surveillé par PHP.
                    // Si une erreur (exception) survient, PHP passera immédiatement
                    // dans le bloc catch plus bas
                    $pdo->beginTransaction();   // Démarre une transaction SQL
                    // Toutes les modifications de la base sont mises en attente
                    // tant que commit() n'est pas exécuté


                    // Prépare une requête SQL d'insertion dans la table movie
                    // La requête est préparée à l'avance pour sécuriser les données
                    // envoyées par l'utilisateur contre les injections SQL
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

                    //  -- Insertion d'une nouvelle ligne dans la table movie
                    //         INSERT INTO movie

                    //         -- Colonnes qui vont recevoir des valeurs
                    //         (
                    //             title,
                    //             synopsis,
                    //             release_date,
                    //             duration,
                    //             price,
                    //             last_modification,
                    //             poster
                    //         )

                    //         -- Début des valeurs à insérer
                    //         VALUES
                    //         (
                    //             ?,      -- titre du film
                    //             ?,      -- synopsis
                    //             ?,      -- date de sortie
                    //             ?,      -- durée
                    //             ?,      -- prix
                    //             NOW(),  -- date et heure actuelles
                    //             ?       -- nom du poster
                    //         )
                    //     ");

                    move_uploaded_file( // Déplace le fichier temporaire vers le dossier posters
                        $_FILES['poster']['tmp_name'], // Fichier temporaire créé par PHP
                        ROOT_PATH . '/database/posters/' . $posterName // Chemin de destination final
                    );

                    $requestMovie->execute([    // Exécute la requête préparée
                        $title,        // Valeur du champ titre saisie dans le formulaire
                        $synopsis,     // Valeur du synopsis saisie dans le formulaire
                        $release_date, // Date de sortie du film
                        $duration,     // Durée du film
                        $price,        // Prix du film
                        $posterName    // Nom du fichier image généré lors de l'upload
                    ]);


                    // Récupération de l'id du film créé
                    $idMovie = $pdo->lastInsertId();



                    /**************************************************************
                     *                        ACTEURS                             *
                     **************************************************************/


                    foreach ($_POST['actor_firstname'] as $key => $firstname) { // Parcourt tous les acteurs saisis dans le formulaire

                        $lastname = $_POST['actor_lastname'][$key]; // Récupère le nom correspondant à l'index actuel
                        $birthdate = $_POST['actor_birthdate'][$key]; // Récupère la date de naissance correspondante

                        if (empty($firstname) || empty($lastname)) { // Si le prénom ou le nom est vide
                            continue; // on passe directement à l'acteur suivant
                        }

                        /* Vérifie si l'acteur existe déjà */

                        $checkActor = $pdo->prepare(" 
                        SELECT id_actor
                        FROM actor
                        WHERE firstname = ?
                        AND lastname = ?
                        ");
                        // $checkActor = $pdo->prepare(" -------Préparation d'une requête de recherche
                        //     SELECT id_actor------------------On récupère seulement l'id de l'acteur
                        //     FROM actor-----------------------Dans la table actor
                        //     WHERE firstname = ?--------------Si prénom et nom correspondent
                        //     AND lastname = ?
                        // ");

                        $checkActor->execute([ // Exécution de la recherche
                            $firstname,
                            $lastname
                        ]);

                        $actor = $checkActor->fetch(); // Récupère le résultat trouvé


                        /* Si l'acteur n'existe pas, on l'insère dans la table actor */

                        if (!$actor) {
                            // Préparation de l'insertion du nouvel acteur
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
                            // Exécute l'insertion
                            $insertActor->execute([
                                $firstname,
                                $lastname,
                                $birthdate
                            ]);
                            // Récupère l'id du nouvel acteur
                            $idActor = $pdo->lastInsertId();
                        } else { // Sinon il existe déjà
                            $idActor = $actor['id_actor']; // On récupère son id existant
                        }


                        /* Liaison film / acteur */
                        // Prépare l'insertion dans la table de liaison play
                        $linkActor = $pdo->prepare("
            INSERT INTO play
            VALUES
            (?,?)
        ");
                        // Crée la liaison entre le film et l'acteur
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

                    foreach (array_unique($_POST['categories']) as $idCategory) {

                        if (empty($idCategory)) {
                        continue;
                        }

                        $requestCategory = $pdo->prepare("
                    INSERT INTO is_in_category
                    VALUES
                    (?,?)
                ");

                        $requestCategory->execute([
                            $idMovie,
                            $idCategory
                        ]);
                    }
                    $pdo->commit(); // Valide définitivement toutes les opérations SQL
                    // Les données sont alors réellement enregistrées dans la base
                    echo "<h2>Movie successfully added!</h2>";  // Le film n'est considéré comme créé 
                    //qu'après toutes les insertions réussies.
                } catch (Exception $e) {  // Début du bloc catch. Si une seule erreur survient dans le try,PHP arrive automatiquement ici.
                    $pdo->rollBack();   // Annule complètement la transaction
                    // Toutes les insertions effectuées depuis beginTransaction()
                    // sont annulées
                    echo "<p style='color:red;'>Database error.</p>";   // Affiche un message d'erreur générique à l'utilisateur
                    // On ne montre pas l'erreur réelle pour éviter de révéler
                    // des informations sur la structure du site ou de la base
                } // fin du catch

            } // fin du else : aucune erreur doublon

        } // fin du else : aucune erreur poster

    } // fin du else : aucune erreur de validation initiale

} // fin du if(isset($_POST['createMovie']))
?>


<main>

    <h1>Create Movie</h1>

    <form method="POST" enctype="multipart/form-data">
        <!--
        Formulaire d'ajout de film

        method="POST"
        => les données seront envoyées dans $_POST côté PHP

        enctype="multipart/form-data"
        => obligatoire pour pouvoir envoyer un fichier (poster)
        -->

        <!--Movie-->
        <p class="form_section">Movie</p>

        <input type="text" name="title" placeholder="Movie Title (Version)" required>

        <textarea name="synopsis" placeholder="Synopsis"></textarea>

        <input type="date" name="release_date" placeholder="Release date" required>

        <input type="time" name="duration" placeholder="Duration" required>

        <input type="number" step="0.01" name="price" placeholder="Price" required>

        <input type="file" name="poster" accept=".jpg,.jpeg" required>


        <!--Actors-->
        <p class="form_section">Actors</p>
        <!--
            Conteneur dans lequel les acteurs seront ajoutés dynamiquement
            via JavaScript. On garde javascript ici pour ne pas que l'utilisateur 
            du site doive recharger la page à chaque ajout d'acteur.
            On reste du côté utilisateur le temps de la saisie. 
            Si on le fait en php, les données doivent être envoyée au serveur 
            puis une requete refaite par l'utilisateur c'est un enfer à l'usage.
        -->

        <div id="actors">
            <div>

                <input type="text" name="actor_firstname[]" list="actorsList" placeholder="Firstname">

                <input type="text" name="actor_lastname[]" placeholder="Lastname">

                <input type="date" name="actor_birthdate[]">

            </div>
        </div>

        <button type="button" onclick="addActor()">
            <!--
            Bouton d'envoi du formulaire
            Son nom permettra le test :
            if(isset($_POST['createMovie']))
        -->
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

        <div id="categories">

            <select name="categories[]">
                
                <option value="">-- Select a Category --</option>

                <?php foreach ($categories as $category): ?>

                    <option value="<?= $category['id_category'] ?>">
                        <?= $category['name'] ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <button type="button" onclick="addCategory()">
            Add a Category
        </button>


        <input type="submit" name="createMovie" value="Create a Film">

    </form>


    <!--AUTO-COMPLETION-->

    <datalist id="actorsList">

        <?php foreach ($actors as $actor): ?>
            <option value="<?= $actor['firstname']; ?>">
            <?php endforeach; ?>

    </datalist>

    <datalist id="actorsList">

        <?php foreach ($actors as $actor): ?>
            <option value="<?= $actor['lastname']; ?>">
            <?php endforeach; ?>

    </datalist>

    <datalist id="directorsList">

        <?php foreach ($directors as $director): ?>
            <option value="<?= $director['firstname']; ?>">
            <?php endforeach; ?>

    </datalist>

    <datalist id="directorsList">

        <?php foreach ($directors as $director): ?>
            <option value="<?= $director['lastname']; ?>">
            <?php endforeach; ?>

    </datalist>


    <!--Ajouter plusieurs acteurs et ou réalisateurs-->

    <script>
        function addActor() {
            let div = document.createElement("div"); // Création d'une balise div

            // Contenu HTML injecté dans la div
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

            document // Ajoute cette nouvelle div à la liste des acteurs
                .getElementById("actors")
                //Cette méthode cherche et sélectionne dans la page 
                //l'élément HTML qui possède l'attribut id="actors"
                .appendChild(div);
            //Cette méthode prend l'élément stocké dans la variable div 
            // (créé avec document.createElement("div")) 
            // et l'ajoute tout à la fin, à l'intérieur de l'élément "actors".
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

        function addCategory() {

            let div = document.createElement("div");

            div.innerHTML = `
        <select name="categories[]">

            <option value="">-- Select a Category --</option>

            <?php foreach ($categories as $category): ?>

                <option value="<?= $category['id_category'] ?>">
                    <?= $category['name'] ?>
                </option>

            <?php endforeach; ?>

        </select>
    `;

            document
                .getElementById("categories")
                .appendChild(div);
        }
    </script>
</main>

<?php include ROOT_PATH . '/common/footer.php'; ?>