<?php
session_start();

require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/database/database.php';

//Vérifier que la requête est en POST et valider le jeton CSRF
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    die('Invalid request');
}

$id_movie = (int)($_POST['id_movie'] ?? 0);
$admin_password = $_POST['admin_password'] ?? '';

if ($id_movie <= 0) {
    die('Invalid movie ID');
}

//Vérifier le mot de passe de l'administrateur en base de données
$statement_admin = $pdo->prepare("SELECT password FROM user WHERE username = 'admin' LIMIT 1");
$statement_admin->execute();
$admin = $statement_admin->fetch(PDO::FETCH_ASSOC);

if (!$admin || !password_verify($admin_password, $admin['password'])) {
    //Mot de passe incorrect : on renvoie sur la page du film avec une erreur
    $_SESSION['error'] = "Incorrect administrator password.";
    header("Location: ./movie.php?id=" . $id_movie);
    exit;
}

try {
    //Récupérer le nom de l'affiche avant de supprimer le film
    $statement_poster = $pdo->prepare("SELECT poster FROM movie WHERE id_movie = ?");
    $statement_poster->execute([$id_movie]);
    $movie = $statement_poster->fetch(PDO::FETCH_ASSOC);

    if (!$movie) {
        die('Movie not found');
    }

    //Démarrer une transaction pour nettoyer toutes les tables liées
    $pdo->beginTransaction();

    $tables = ['cart', 'is_in_category', 'is_in_purchase', 'play', 'realise'];
    foreach ($tables as $table) {
        $statement = $pdo->prepare("DELETE FROM $table WHERE id_movie = ?");
        $statement->execute([$id_movie]);
    }

    //Supprimer le film lui-même
    $statement_delete_movie = $pdo->prepare("DELETE FROM movie WHERE id_movie = ?");
    $statement_delete_movie->execute([$id_movie]);

    //Valider la suppression en base
    $pdo->commit();

    //Supprimer le fichier image
    if (!empty($movie['poster'])) {
        $poster_path = ROOT_PATH . '/database/posters/' . $movie['poster'];
        if (file_exists($poster_path)) {
            unlink($poster_path);
        }
    }

    //Rediriger vers la page d'accueil avec un message 
    $_SESSION['message_admin'] = "Movie deleted";
    header("Location: ../homepage/homepage.php");
    exit;

} catch (Exception $e) {
    // En cas d'erreur SQL, on annule tout pour ne pas corrompre la base
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die("Error deleting movie: " . $e->getMessage());
}
