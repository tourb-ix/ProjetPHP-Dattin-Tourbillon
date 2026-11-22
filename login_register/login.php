<?php 
    //On démarre la session pour avoir les données de l'utilisateur tant qu'il est sur le site
    session_start();

    $links_css=['/login_register/login_register.css'];
    $links_js=['/common/common.js'];
    require_once __DIR__.'/../config.php';
    include ROOT_PATH.'/common/header.php';
    require_once ROOT_PATH.'/database/database.php';

    //Si l'utilisateur est déjà connecté, on le redirige vers l'accueil
    if (isset($_SESSION['email'])) {
        header("Location: ../homepage/homepage.php");
        exit;
    }

    $email="";
    $login_error="";

    //Gestion de blocage du compte en cas de tentatives échouées de connexion
    $max_attempts = 3;
    $lockout_duration = 60;
    $locked=false; //permet de savoir si un compte est bloqué ou non
    $remaining_time=0;

    if (!isset($_SESSION['count_failure'])) {
        $_SESSION['count_failure'] = 0;
    }

    if (isset($_SESSION['lockout_time'])) {
        if (time() < $_SESSION['lockout_time']) {
            // Le délai n'est pas encore écoulé
            $locked=true;
            $remaining_time=$_SESSION['lockout_time'] - time();
            $login_error="Too many failed attempts. Please wait {$remaining_time} seconds before trying again.";
        }
        else {
            //Le délai est écoulé
            unset($_SESSION['lockout_time']);
            $_SESSION['count_failure'] = 0;
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST" && !$locked) {
        $email = trim($_POST['email'] ?? "");
        $password = $_POST['password'] ??  "";

        if (empty($email) || empty($password)) {
            $login_error = "Please fill in both email and password.";
        }
        else{
            //On cherche si l'email est bien dans la base de données
            $request = $pdo->prepare("SELECT email, username, password FROM user WHERE email = :email LIMIT 1");
            $request->execute(['email' => $email]);
            $user = $request->fetch();
        
            //On vérifie que l'utilisateur existe et que le mot de passe correspond au hash
            if ($user && password_verify($password, $user['password'])) {
                //On nettoie le compteur et on commence la connexion
                unset($_SESSION['login_attempts'], $_SESSION['lockout_time']);

                // Sécurité : régénère l'ID de session pour éviter le vol de session
                session_regenerate_id(true);

                // 4. On sauvegarde les infos utiles en session
                $_SESSION['email'] = $user['email'];
                $_SESSION['username'] = $user['username'];

                //Redirection vers la page d'accueil une fois logged in
                header("Location: ../homepage/homepage.php");
                exit;
            }
            else {
                
                //Augmentation du compteur
                $_SESSION['count_failure']++;
                if ($_SESSION['count_failure'] >= $max_attempts) {
                    // Seuil atteint : on déclenche le timeout
                    $_SESSION['lockout_time'] = time() + $lockout_duration;
                    $is_locked = true;
                    $login_error = "Too many failed attempts. Please wait {$lockout_duration} seconds before trying again.";
                } else {
                    //Message vague pour éviter qu'une personne malveillante ait des informations sur le fonctionnement de la page ou ed la base de données
                    $login_error = "Invalid email or password.";
                }
            }
        }
    }
?>

<main>
    <h2>Login to <span id="join">Internet Movie Database & co</span></h2>

    <?php 
        if ($login_error!=""){
            echo "<p class='error_message'>$login_error</p>";
        }
    ?>

    <form action="" method="POST">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" autocomplete="email" required  />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required />

        <button type="submit">Log in</button>
    </form>
</main>

<?php include ROOT_PATH.'/common/footer.php'; ?>