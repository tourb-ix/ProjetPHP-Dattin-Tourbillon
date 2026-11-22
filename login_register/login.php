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

    $email = "";
    $login_error = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = trim($_POST['email'] ?? "");
        $password = $_POST['password'] ??  "";

        if (empty($email) || empty($password)) {
            $login_error = "Please fill in both email and password.";
        } else {
            //On cherche si l'email est bien dans la base de données
            $request = $pdo->prepare("SELECT email, username, password FROM user WHERE email = :email LIMIT 1");
            $request->execute(['email' => $email]);
            $user = $request->fetch();
            print_r($user);
            echo password_hash($password, PASSWORD_DEFAULT);
            //On vérifie que l'utilisateur existe et que le mot de passe correspond au hash
            if ($user && password_verify($password, $user['password'])) {
                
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
                //Message vague pour éviter qu'une personne malveillante ait des informations sur le fonctionnement de la page ou ed la base de données
                $login_error = "Invalid email or password.";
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