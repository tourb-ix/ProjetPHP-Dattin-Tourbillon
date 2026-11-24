<?php
    session_start();
    
    //redirection pour éviter d'atteindre la page via l'url sans être connecté
    if (!isset($_SESSION["email"])) {
        header('Location: ../login_register/login.php');
    exit;
    }
    
    $links_css=['/profile/profile.css'];
    $links_js=['/login_register/register.js'];
    require_once __DIR__.'/../config.php';
    require_once ROOT_PATH.'/database/database.php'; //Connexion à la base de données

    $email=$_SESSION["email"];
    $username=$_SESSION["username"];
    
    $general_error="";
    $message="";
    $password_error="";
    $username_error="";
    $street_error="";

    //Récupération des informations de l'utilisateur
    $sql_select = "SELECT u.email, u.username, u.password, u.birth_date, u.firstname, u.lastname, u.id_address, 
                      a.zipcode, a.city, a.street 
               FROM user u 
               LEFT JOIN address a ON u.id_address = a.id_address 
               WHERE u.email = :email";
    $statement = $pdo->prepare($sql_select);
    $statement->execute(['email' => $email]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    //Redirection s'il n'y a pas d'utilisateur correspondant à l'email dans la base de données
    if (!$user) {
        session_destroy();
        header('Location: ../login_register/login.php');
        exit();
    }

    $firstname=$user['firstname'];
    $lastname=$user['lastname'];
    $birth_date=$user['birth_date'];
    $zipcode=$user['zipcode'];
    $city=$user['city'];
    $street=$user['street'];

    // Récupération des derniers achats de l'utilisateur
    $sql_purchases = "SELECT p.id_purchase, p.date_purchase, m.title, m.price, m.poster 
                    FROM purchase p
                    INNER JOIN is_in_purchase iip ON p.id_purchase = iip.id_purchase
                    INNER JOIN movie m ON iip.id_movie = m.id_movie
                    WHERE p.email = :email
                    ORDER BY p.date_purchase DESC, p.id_purchase DESC";

    $statement_purchases = $pdo->prepare($sql_purchases);
    $statement_purchases->execute(['email' => $email]);
    $raw_purchases = $statement_purchases->fetchAll(PDO::FETCH_ASSOC);

    // Regroupement des films par numéro de commande
    $purchases = [];
    foreach($raw_purchases as $row){ //permet de récupérer les informations de tous les films de la commande
        $id = $row['id_purchase'];   //récupération du numéro de commande
        if(!isset($purchases[$id])){
            //création du tableau contenant la commande
            $purchases[$id] = [
                'date' => $row['date_purchase'], //date de la commande
                'total' => 0, //prix total de la commande
                'movies' => []  //liste des film de la commande
            ];
        }
        //ajout des informations du film (prix et titre)
        $purchases[$id]['movies'][]=[
            'title' => $row['title'],
            'price' => $row['price'],
        ];
        $purchases[$id]['total']+=(float)$row['price']; //ajout du prix du film pour calculer le prix total de la commande
    }

    

    if ($_SERVER['REQUEST_METHOD'] === "POST") {
        $email=trim($_SESSION['email']);
        $username=trim($_POST['username']);
        $firstname=trim($_POST['firstname']);
        $lastname=trim($_POST['lastname']);
        $birth_date=$_POST['birth_date'] ?? NULL;
        $zipcode=trim($_POST['zipcode']);
        $city=trim($_POST['city']);
        $street=trim($_POST['street']);
        $old_password=$_POST['old_password'] ?? "";
        $password=$_POST['password'] ?? "";
        $password_confirm=$_POST['password_confirm'] ?? "";

        if(!empty($password) || !empty($password_confirm) || !empty($old_password)){
            
            //password
            if($password==='' || $password_confirm===''){
                $password_error="WARNING : Password required.";
            }
            elseif((!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{7,}$/', $password))){
                $password_error="WARNING : A stronger password is recommended. Please enter a password with a least seven caracters including one uppercase letter, one number and one special caracter.";
            }
            elseif($password!=$password_confirm){
                $password_error="ERROR : Passwords are not identical !";
            }
        }

        //Gestion d'erreurs
        //password fait plus haut

        //username
        if($username===''){
            $username_error="WARNING : Username required.";
        }

        //street
        if(!empty($street) && !preg_match('/^[0-9]+\s+[a-zA-ZÀ-ÿ0-9\s\'\-.,]{3,}$/u', $street)) {
            $street_error = "ERROR : Wrong input format. Street needs to start with a number followed by the street name (e.g. '1 Wood street').";
        }
        if(!empty($zipcode) || !empty($city) || !empty($street)) {
            if (empty($zipcode) || empty($city) || empty($street)) {
                $street_error = "ERROR : Please fill in all address fields (street, city and zipcode) or leave them all empty.";
            }
        }

        if(empty($password_error) && empty($username_error) && empty($street_error)){
            try{
            //Début d'une transaction pour sécuriser les modifications sur 2 tables
            $pdo->beginTransaction();

            $id_address = $user['id_address'];

                //table address
                if ($id_address) {
                    //UPDATE si l'utilisateur a déjà une adresse
                    $sql_address = "UPDATE address SET street = :street, zipcode = :zipcode, city = :city WHERE id_address = :id_address";
                    $statement_address = $pdo->prepare($sql_address);
                    $statement_address->execute([
                        'street' => $street,
                        'zipcode' => $zipcode,
                        'city' => $city,
                        'id_address' => $id_address
                    ]);
                }
                
                elseif(!empty($street) && !empty($zipcode) && !empty($city)) {
                    //INSERT si l'utilisateur n'a pas encore d'adresse
                    $sql_address = "INSERT INTO address (street, zipcode, city) VALUES (:street, :zipcode, :city)";
                    $statement_address = $pdo->prepare($sql_address);
                    $statement_address->execute([
                        'street' => $street,
                        'zipcode' => $zipcode,
                        'city' => $city
                    ]);
                    //On récupère l'ID généré automatiquement pour la table user
                    $id_address = $pdo->lastInsertId();
                }
            
            //table user
            $birth_date_db = !empty($birth_date) ? $birth_date : null;
            $sql_user = "UPDATE user SET username = :username, firstname = :firstname, lastname = :lastname, birth_date = :birth_date, id_address = :id_address WHERE email = :email";
            $statement_user = $pdo->prepare($sql_user);
            $statement_user->execute([
                'username' => $username,
                'firstname' => $firstname,
                'lastname' => $lastname,
                'birth_date' => $birth_date_db,
                'id_address' => $id_address,
                'email' => $email
            ]);

            //Gestion optionnelle du mot de passe
            if(!empty($password)){
                if(!password_verify($old_password, $user['password'])){
                    throw new Exception("ERROR : Old password is not correct");
                }
                else {
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    $statement_password = $pdo->prepare("UPDATE user SET password = :password WHERE email = :email");
                    $statement_password->execute(['password' => $password_hash, 'email' => $email]);
                }
            }

            // Tout s'est bien passé, on valide les changements en BDD
            $pdo->commit();

            // Rechargement des données mises à jour
            $statement = $pdo->prepare($sql_select);
            $statement->execute(['email' => $email]);
            $user = $statement->fetch(PDO::FETCH_ASSOC);
            $_SESSION['username']=$username;

            //Redirection sur la page des informations de profil avec toutes les informations mises à jour
            header('Location: ../profile/profile.php?action=info&success=1');
            exit();
            }
            catch (Exception $error) {
                // En cas d'erreur, on annule tout
                $pdo->rollBack();
                $general_error = $error->getMessage();
            }
        }
    }
    //On met un message de succès si on a mit une information à jour
    if (isset($_GET['success']) && $_GET['success'] == 1) {
        $message = "Your profile is up to date.";
    }
    $edition=(isset($_GET['action']) && $_GET['action'] === 'modify') || (!empty($password_error) || !empty($username_error) || !empty($street_error));
    include ROOT_PATH.'/common/header.php';
?>

<main>
    <h1>My Profile</h1>

    <?php if (!empty($message)): ?>
        <div class="success_message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (!empty($general_error)): ?>
        <div class="error_message"><?= htmlspecialchars($general_error) ?></div>
    <?php endif; ?>

<!--Si le mode édition est activé, on affiche un formulaire-->
    <?php if ($edition): ?>
        <form action="" method="POST">
            <p class="form_section">Connection informations</p>

    <!--email-->

            <label>Email (cannot be changed)</label>
            <input type="email" value="<?php echo htmlspecialchars($email); ?>" disabled/>

    <!--password-->

            <label for="old_password">Old password</label>
            <input type="password" id="old_password" name="old_password"/>

            <label for="password">Password</span></label>
            <input type="password" id="password" name="password" placeholder="Password" pattern="(?=.*[A-Z])(?=.*[\W_]).{7,}"/>
            <p>Password conditions :</p>
            <p id='length' class='invalid'>At least 7 caracters</p>
            <p id='uppercase' class='invalid'>At least one uppercase letter</p>
            <p id='number' class='invalid'>At least one number</p>
            <p id='special' class='invalid'>At least one special caracter</p>
            <label for="password_confirm">Password confirmation</span></label>
            <input type="password" id="password_confirm" name="password_confirm" placeholder="Password"/>
            <?php
                if($password_error!=""){
                    echo "<p class='error_message'>$password_error</p>";
                }
            ?>
            <p class="form_section">Visibility on the website</p>

    <!--Username-->        

            <label for="username">Username</span></label>
            <input type="text" id="username" name="username" placeholder="username" value="<?php echo htmlspecialchars((string)$username); ?>" required/>
            <?php
                if($username_error!=""){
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
            <input type="date" id="birth_date" name="birth_date" value="<?php echo htmlspecialchars((string)$birth_date); ?>"/>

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
        </form>
        <!--Bouton annuler pour revenir sur la page profil -->
        <a href="profile.php?action=info" class="btn">Cancel</a>

    <!--Sinon, on affiche les informations de l'utilisateur -->
    <?php else: ?>
        <div class="profile_info">
            <h3>Profile informations</h3>
            <div class="p_info">
                <p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
                <p><strong>Username :</strong> <?= htmlspecialchars($user['username'] ?? '') ?></p>
                <p><strong>Firstname :</strong> <?= htmlspecialchars($user['firstname'] ?? '') ?></p>
                <p><strong>Lastname :</strong> <?= htmlspecialchars($user['lastname'] ?? '') ?></p>
                <p><strong>Birth date :</strong> <?= htmlspecialchars($user['birth_date'] ?? '') ?></p>
            </div>

            <hr>

            <h3>Address</h3>
            <div class="p_info">
                <p><strong>Street :</strong> <?= htmlspecialchars($user['street']) ?></p>
                <p><strong>City :</strong> <?= htmlspecialchars($user['city']) ?></p>
                <p><strong>Zipcode :</strong> <?= htmlspecialchars($user['zipcode']) ?></p>
        
            </div>

            <hr>

            <!--Permet de consulter les différents achats d'un utilisateur-->
            <h3>Recent Purchases</h3>
            <div class="p_info">
                <?php if (empty($purchases)): ?>
                    <p>You haven't made any purchases yet.</p>
                <?php else: ?>
                    <?php foreach ($purchases as $id_purchase => $order): ?>
                        <div class="purchase_item">
                            <p>
                                <strong>Order #<?= htmlspecialchars((string)$id_purchase) ?></strong> 
                                — <?= htmlspecialchars(date('d/m/Y H:i', strtotime($order['date']))) ?> 
                                (Total: <strong><?= number_format($order['total'], 2) ?> €</strong>)
                            </p>
                            <ul>
                                <?php foreach ($order['movies'] as $movie): ?>
                                    <li>
                                        <?= htmlspecialchars($movie['title']) ?> — <?= number_format((float)$movie['price'], 2) ?> €
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <hr>

            <a href="profile.php?action=modify" class="btn">Modify</a>

            <?php if ($_SESSION['email']==='administrator@database.com'): ?>
                <a href="../create_movie/create_movie.php" class="btn">Add a movie</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    </form>
</main>

<?php include ROOT_PATH.'/common/footer.php'; ?>