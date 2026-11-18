<?php
    session_start();

    // 2. On vide toutes les variables de session
    $_SESSION = [];

    // 3. On supprime le cookie de session dans le navigateur (bonne pratique de sécurité)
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

    // 4. On détruit définitivement la session côté serveur
    session_destroy();

    // 5. On redirige vers la page d'accueil
    header('Location: /homepage/homepage.php');
    exit;