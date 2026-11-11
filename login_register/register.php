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
    
    $link_css='/login_register/login_register.css';
    require_once __DIR__.'/../config.php';
    include ROOT_PATH.'/common/header.php';

    if ($_SERVER["REQUEST_METHOD"] === "POST"){ 
        $firstname=trim($_POST['firstname'] ?? '');
        $lastname=trim($_POST['lastname'] ?? '');
        $email=trim($_POST['firstname'] ?? '');
        $password=$_POST['password'] ?? '';
        $password_confirm=$_POST['password_confirm'] ?? '';
        $birth_date=trim($_POST['birth_date'] ?? '');
        $zipcode=trim($_POST['zipcode'] ?? '');
        $city=trim($_POST['city'] ?? '');
        $street=trim($_POST['street'] ?? '');
    }
?>

<main>
    <h2>Do you want to join the community of <span style="color:black">Internet Movie Database & co</span> ?</h2>
    <form action="" method="POST">
        <p style="text-decoration:underline;">Connection informations</p>

<!--email-->

        <label for="email">Email <span style="color:red">*</span></label>
        <input type="email" id="email" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" placeholder="exemple@email.com" value="<?php echo trim(htmlspecialchars((string)$email)); ?>" required/>
        <?php
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "<p class='error_input'>Wrong input format. Email needs to be in a 'exemple@email.com' format.</p>";
            }
        
        ?>

<!--password-->

        <label for="password">Password <span style="color:red">*</span></label>
        <input type="password" id="password" name="password" placeholder="Password" pattern="(?=.*[A-Z])(?=.*[\W_]).{7,}" value="<?php echo trim(htmlspecialchars((string)$password)); ?>" />

        <label for="password_confirm">Password confirmation <span style="color:red">*</span></label>
        <input type="password" id="pass_confirm" name="password_confirm" placeholder="Password" value="<?php echo trim(htmlspecialchars((string)$password_confirm)); ?>" />
        <?php
            if($password!=$password_confirm){
                echo "<p class='error_input'>Wrong input. Passwords must be identical.</p>";
            }
        ?>

        <p style="text-decoration:underline;">Personnal informations</p>

<!--firstname-->

        <label for="firstname">Firstname <span style="color:red">*</span></label>
        <input type="text" id="firstname" name="firstname" placeholder="John" value="" />

<!--lastname-->

        <label for="lastname">Lastname <span style="color:red">*</span></label>
        <input type="text" id="lastname" name="lastname" placeholder="Doe" value="" />

<!--birsth_date-->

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