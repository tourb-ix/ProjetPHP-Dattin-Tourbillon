<?php
    $links_css=['/login_register/login_register.css'];
    $links_js=['/login_register/register.js', '/common/common.js'];
    require_once __DIR__.'/../config.php';
    include ROOT_PATH.'/common/header.php';
    require_once ROOT_PATH.'/database/database.php';

    $email="";
    $password="";
    $password_confirm="";
    $username="";
    $firstname="";
    $lastname="";
    $birth_date="";
    $zipcode="";
    $city="";
    $street="";

    $email_error="";
    $password_error="";
    $username_error="";
    $street_error="";

    $success_message="";

    if ($_SERVER["REQUEST_METHOD"] === "POST"){ 
        $email=trim($_POST['email'] ?? '');
        $password=$_POST['password'] ?? '';
        $password_confirm=$_POST['password_confirm'] ?? '';
        $username=trim($_POST['username'] ?? '');
        $firstname=trim($_POST['firstname'] ?? '');
        $lastname=trim($_POST['lastname'] ?? '');
        $birth_date=trim($_POST['birth_date'] ?? '');
        $zipcode=trim($_POST['zipcode'] ?? '');
        $city=trim($_POST['city'] ?? '');
        $street=trim($_POST['street'] ?? '');
    
    //Gestion d'erreurs
        //email
        if($email===''){
            $email_error="Email required.";
        }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email_error="Wrong input format. Email needs to be in a 'exemple@email.com' format.";
        }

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

        //Insertion dans la base de donnée
        if($email_error==="" && $password_error==="" && $username_error===""){
            //Ces lignes font en sorte d'éviter la faille de sécurité liée à un input malveillant comme " ' || '1'==1" 
            //On vérifie d'abord si l'email ou l'username n'est pas déjà renseigné dans la base de données
            $user_check_request = $pdo->prepare("SELECT email, username FROM user WHERE email = :email OR username = :username LIMIT 1");
            $user_check_request->execute([
                'email'    => $email,
                'username' => $username
                ]);

            $existing_user = $user_check_request->fetch();

            if($existing_user) {
                if($existing_user['email'] === $email){
                    $email_error = "This email is already registered.";
                }
                if ($existing_user['username'] === $username) {
                    $username_error = "This username is already taken.";
                }
            }
            else{
                // Hachage sécurisé du mot de passe
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                try {
                    //Démarre la transaction. Cela nous permettra d'annuler l'insertion dans la table address si un problème arrive lors de l'insertion dans la table user
                    $pdo->beginTransaction();

                    //L'adresse étant facultative, on initie la donnée dans la base
                    $id_address=NULL;
                    if ($zipcode!="" && $city!="" && $street!="") {

                        //On vérifie d'abord si l'adresse existe déjà dans la base de données
                        $city_normalized = ucfirst(strtolower($city));
                        $address_check_request = "SELECT id_address FROM address 
                            WHERE zipcode = :zipcode 
                            AND LOWER(city) = LOWER(:city) 
                            AND LOWER(street) = LOWER(:street) 
                            LIMIT 1";
                        $address_check_statement = $pdo->prepare($address_check_request);
                        $address_check_statement->execute([
                            'zipcode' => $zipcode,
                            'city'    => $city_normalized,
                            'street'  => $street
                        ]);

                        $existing_address = $address_check_statement->fetch();

                        if($existing_address) {
                            //On utilise l'id de l'adresse si elle existe déjà dans la base de données
                            $id_address = $existing_address['id_address'];
                        }
                        else{
                            //On insert une entrée dans la table address pour générer un identifiant que l'on utilisera pour l'insertion dans la table user
                            //Les deux points devant les variables servent à leur donner leurs valeurs plus tard, lors de l'exécution de la requête
                            $address_request = "INSERT INTO address (zipcode, city, street) 
                                    VALUES (:zipcode, :city, :street)";
                            $address_statement = $pdo->prepare($address_request);
                            $address_statement->execute([
                                'zipcode' => $zipcode,
                                'city'    => $city_normalized,
                                'street'  => $street
                            ]);

                            //Récupération de l'identifiant de l'entrée dans la table address
                            $id_address = $pdo->lastInsertId();
                        }
                    }

                    //Gestion de la date de naissance falcultative
                    $birth_date_db = !empty($birth_date) ? $birth_date : null;
                    //On insert ensuite une entrée dans la table user avec l'id de l'adresse s'il existe (déjà présent ou tout just créé) ou null par défault
                    $user_request = "INSERT INTO user(email, password, username, firstname, lastname, birth_date, id_address) 
                            VALUES (:email, :password, :username, :firstname, :lastname, :birth_date, :id_address)";
                    $user_statement = $pdo->prepare($user_request);
                    $user_statement->execute([  
                        'email'      => $email,
                        'password'   => $hashed_password,
                        'username'   => $username,
                        'firstname'  => $firstname,
                        'lastname'   => $lastname,
                        'birth_date' => $birth_date_db,
                        'id_address' => $id_address
                    ]);
                    
                    $pdo->commit();
                    $success_message = "Account created successfully!";
                }
                catch (PDOException $error) {
                    // En cas d'erreur, on annule tout (même l'adresse insérée)
                    $pdo->rollBack();
                    die("Registration error : " . $error->getMessage());
                }
            
            }
        }
    
    }
?>

<main>
    <h2>Do you want to join the community of <span id="join">Internet Movie Database & co</span> ?</h2>
    
    <!--On affiche le message de succès et un moyen d'aller vers la page de login en cas de réussite d'enregistrement-->
    <?php if($success_message!=""): ?>

            <h3 class='success_message'><?= htmlspecialchars($success_message) ?></h3>
            <a href="login.php" class="login_button">Go to Login page</a>

    <!--On affiche le formulaire sinon-->
    <?php else: ?>       
    <form action="" method="POST">
        <p class="form_section">Connection informations</p>

<!--email-->

        <label for="email">Email <span class="star">*</span></label>
   
        <input type="email" id="email" name="email" pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}" placeholder="exemple@email.com" value="<?php echo trim(htmlspecialchars((string)$email)); ?>" required/>
        <?php
            if($email_error!=""){
                echo "<p class='error_message'>$email_error</p>";
            }
        ?>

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

<!--address-->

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

        <button type="submit">Sign-in !</button>
    </form>
    <?php endif; ?>
</main>

<?php include ROOT_PATH.'/common/footer.php'; ?>