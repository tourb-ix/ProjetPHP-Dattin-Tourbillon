<?php
    session_start();

    //On vide la variable $_SESSION
    $_SESSION = [];

    //On supprime le cookie de session dans le navigateur
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    //Destruction définitive de la session côté serveur
    session_destroy();

    //Redirection vers la page d'accueil
    header('Location: /homepage/homepage.php');
    exit;
?>