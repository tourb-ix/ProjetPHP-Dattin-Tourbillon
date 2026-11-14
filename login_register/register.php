<?php
    $firstname="";
    $lastname="";
    $email="";
    $password="";
    $password_confirm="";
    $birth_date="";
    $zipcode="";
    $city="";
    $street="";

    $email_error="";
    $password_error="";
    
    $link_css='/login_register/login_register.css';
    require_once __DIR__.'/../config.php';
    include ROOT_PATH.'/common/header.php';

    if ($_SERVER["REQUEST_METHOD"] === "POST"){ 
        $firstname=trim($_POST['firstname'] ?? '');
        $lastname=trim($_POST['lastname'] ?? '');
        $email=trim($_POST['email'] ?? '');
        $password=$_POST['password'] ?? '';
        $password_confirm=$_POST['password_confirm'] ?? '';
        $birth_date=trim($_POST['birth_date'] ?? '');
        $zipcode=trim($_POST['zipcode'] ?? '');
        $city=trim($_POST['city'] ?? '');
        $street=trim($_POST['street'] ?? '');
    print_r($_POST);
    //Gestion d'erreurs
        //email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email_error="Wrong input format. Email needs to be in a 'exemple@email.com' format.";
        }
        //password
        if((preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{7,}$/', $password))){
            $password_error="A stronger password is recommended. Please enter a password with a least seven caracters including one uppercase letter, one number and one special caracter.";
        }
        elseif($password!=$password_confirm){
            $password_error="Passwords are not identical !";
        }
    
    }
?>

<main>
    <h2>Do you want to join the community of <span style="color:black">Internet Movie Database & co</span> ?</h2>
    <form action="" method="POST">
        <p style="text-decoration:underline;">Connection informations</p>

<!--email-->

        <label for="email">Email <span style="color:red">*</span></label>
        <input type="email" id="email" name="email" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" placeholder="exemple@email.com" value="<?php echo trim(htmlspecialchars((string)$email)); ?>" required/>
        <?php
            if($email_error!=""){
                echo "<p id='error_message'>$email_error</p>";
            }
        ?>

<!--password-->
        <p>Password conditions :</p>
        <ul aria-labelledby="password conditions">
            <li>At least 7 caracters</li>
            <li>At least one uppercase letter</li>
            <li>At least one number</li>
            <li>At least one special caracter</li>
        </ul>
        <label for="password">Password <span style="color:red">*</span></label>
        <input type="password" id="password" name="password" placeholder="Password" pattern="(?=.*[A-Z])(?=.*[\W_]).{7,}" value="<?php echo trim(htmlspecialchars((string)$password)); ?>" required />

        <label for="password_confirm">Password confirmation <span style="color:red">*</span></label>
        <input type="password" id="pass_confirm" name="password_confirm" placeholder="Password" value="<?php echo trim(htmlspecialchars((string)$password_confirm)); ?>" required/>
        <?php
            if($password_error!=""){
                echo "<p id='error_message'>$password_error</p>";
            }
        ?>

        <p style="text-decoration:underline;">Personnal informations</p>

<!--firstname-->

        <label for="firstname">Firstname <span style="color:red">*</span></label>
        <input type="text" id="firstname" name="firstname" placeholder="John" value="" />

<!--lastname-->

        <label for="lastname">Lastname <span style="color:red">*</span></label>
        <input type="text" id="lastname" name="lastname" placeholder="Doe" value="" />

<!--birth_date-->

        <label for="birth_date">Date of birth</label>
        <input type="text" id="birth_date" name="birth_date" placeholder="dd/mm/yyyy or dd-mm-yyyy" value=""/>

        <p style="text-decoration:underline;">Address</p>

        <label for="zipcode">Zipcode</label>
        <input type="text" id="zipcode" name="zipcode" placeholder="00000 or other formats" value=""/>

        <label for="city">City</label>
        <input type="text" id="city" name="city" placeholder="New-York" value=""/>

        <label for="street">Street</label>
        <input type="text" id="street" name="street" placeholder="1 Wood street " value=""/>
 
        <button type="submit">Sign-in !</button>
    </form>
</main>

<?php include ROOT_PATH.'/common/footer.php'; ?>