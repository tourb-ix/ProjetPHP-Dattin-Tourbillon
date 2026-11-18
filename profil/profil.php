<?php
    session_start();
    require_once __DIR__.'/../config.php';
    include ROOT_PATH.'/common/header.php';
    require_once ROOT_PATH.'/database/database.php';

    //redirection pour éviter d'atteindre la page via l'url sans être connecté
    if (!isset($_SESSION["email"])) {
        header('Location: ../login_register/login.php');
    exit;
    }

    $email=$_SESSION["email"];
    $username=$_SESSION["username"];
    
    $message="";
    $password_error="";
    $username_error="";
    $street_error="";


    if ($_SERVER['REQUEST_METHOD'] === "POST") {
        $email=trim($_POST['email']);
        $username=trim($_POST['username']);
        $firstname=trim($_POST['firstname']);
        $lastname=trim($_POST['lastname']);
        $birth_date=trim($_POST['birth_date']);
        $zipcode=trim($_POST['zipcode']);
        $city=trim($_POST['city']);
        $street=trim($_POST['street']);

        //Gestion d'erreurs
        //password
        if($password==='' || $password_confirm===''){
            $password_error="Password required.";
        }
        elseif((!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{7,}$/', $password))){
            $password_error="A stronger password is recommended. Please enter a password with a least seven caracters including one uppercase letter, one number and one special caracter.";
        }
        elseif($password!=$password_confirm){
            $password_error="Passwords are not identical !";
        }

        //username
        if($username===''){
            $username_error="Username required.";
        }

        //street
        if (!empty($street) && !preg_match('/^[0-9]+\s+[a-zA-ZÀ-ÿ0-9\s\'\-.,]{3,}$/u', $street)) {
            $street_error = "Wrong input format. Street needs to start with a number followed by the street name (e.g. '1 Wood street').";
        }
        if (!empty($zipcode) || !empty($city) || !empty($street)) {
            if (empty($zipcode) || empty($city) || empty($street)) {
                $street_error = "Please fill in all address fields (street, city and zipcode) or leave them all empty.";
            }
        }

        $sql_update = "UPDATE user SET username = :username, birth_date = :birth_date, zipcode = :zipcode, city = :city, street = :street WHERE email = :email";
        $statement = $pdo->prepare($sql_update);
        $statement->execute([
            'username'=>$username,
            'birth_date'=>$birthdate,
            'zipcode'=>$zipcode,
            'city'=>$city,
            'street'=>$street,
            'email'=>$email,
        ]);
    }
?>

<main>
    <h1>Mon Profil</h1>

    <?php if (!empty($message)): ?>
        <div class="success_message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (!empty($erreur)): ?>
        <div class="error_message"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

<!--Si le mode édition est activé, on affiche un formulaire-->
    <?php if ($mode_edition): ?>
        <form action="" method="POST">
        <p class="form_section">Connection informations</p>

    <!--email-->

            <label>Email (cannot be changed)</label>
            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled/>

    <!--password-->
    
            <label for="password">Password <span class="star">*</span></label>
            <input type="password" id="password" name="password" placeholder="Password" pattern="(?=.*[A-Z])(?=.*[\W_]).{7,}" value="<?php echo htmlspecialchars((string)$password); ?>" required />
            <p>Password conditions :</p>
            <p id='length' class='invalid'>At least 7 caracters</p>
            <p id='uppercase' class='invalid'>At least one uppercase letter</p>
            <p id='number' class='invalid'>At least one number</p>
            <p id='special' class='invalid'>At least one special caracter</p>
            <label for="password_confirm">Password confirmation <span class="star">*</span></label>
            <input type="password" id="password_confirm" name="password_confirm" placeholder="Password" value="<?php echo htmlspecialchars((string)$password_confirm); ?>" required/>
            <?php
                if($password_error!=""){
                    echo "<p class='error_message'>$password_error</p>";
                }
            ?>
            <p class="form_section">Visibility on the website</p>

    <!--Username-->        

            <label for="username">Username (visible by other users) <span class="star">*</span></label>
            <input type="text" id="username" name="username" placeholder="username" value="<?php echo htmlspecialchars((string)$username); ?>" required/>
            <?php
                if($password_error!=""){
                    echo "<p class='error_message'>$username_error</p>";
                }
            ?>

            <p class="form_section">Personnal informations (Optionnal)</p>

    <!--firstname-->

            <label for="firstname">Firstname</label>
            <input type="text" id="firstname" name="firstname" placeholder="John" value="<?php echo htmlspecialchars((string)$firstname); ?>" />

    <!--lastname-->

            <label for="lastname">Lastname</label>
            <input type="text" id="lastname" name="lastname" placeholder="Doe" value="<?php echo htmlspecialchars((string)$lastname); ?>" />

    <!--birth_date-->

            <label for="birth_date">Date of birth</label>
            <input type="date" id="birth_date" name="birth_date" placeholder="dd/mm/yyyy or dd-mm-yyyy" value="<?php echo htmlspecialchars((string)$birth_date); ?>"/>

            <p class="form_section">Address</p>

            <label for="zipcode">Zipcode</label>
            <input type="text" id="zipcode" name="zipcode" placeholder="00000 or other formats" value="<?php echo htmlspecialchars((string)$zipcode); ?>"/>

            <label for="city">City</label>
            <input type="text" id="city" name="city" placeholder="New-York" value="<?php echo htmlspecialchars((string)$city); ?>"/>

            <label for="street">Street</label>
            <input type="text" id="street" name="street" placeholder="1 Wood street" pattern="[0-9]+\s+[a-zA-ZÀ-ÿ0-9\s'\-.,]{3,}" value="<?php echo htmlspecialchars((string)$street); ?>"/>
            <?php
                if($street_error!=""){
                    echo "<p class='error_message'>$street_error</p>";
                }
            ?>

            <button type="submit">Save changes</button>
    <?php endif; ?>
    </form>
</main>

<?php include ROOT_PATH.'/common/footer.php'; ?>