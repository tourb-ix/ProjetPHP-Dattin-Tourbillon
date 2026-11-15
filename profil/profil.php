<?php
    session_start();
    require_once __DIR__.'/../config.php';
    include ROOT_PATH.'/common/header.php';
    
    //redirection pour éviter d'atteindre la page via l'url sans être connecté
    if (!isset($_SESSION['user_email'])) {
        header('Location: login.php');
    exit;
    }
?>

<main>
    <form action="" method="POST">
        <!-- Email qui ne peut pas être changé -->
        <label for="email">Email (cannot be changed)</label>
        <input type="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" disabled />

        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required />

        <label for="firstname">First name</label>
        <input type="text" id="firstname" name="firstname" value="<?= htmlspecialchars($user['firstname']) ?>" required />

        <label for="lastname">Last name</label>
        <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($user['lastname']) ?>" required />

        <label for="birth_date">Birth date</label>
        <input type="date" id="birth_date" name="birth_date" value="<?= htmlspecialchars((string)$user['birth_date']) ?>" />

        <h3>Address (optional)</h3>
        <label for="street">Street</label>
        <input type="text" id="street" name="street" value="<?= htmlspecialchars((string)$user['street']) ?>" />

        <label for="zipcode">Zipcode</label>
        <input type="text" id="zipcode" name="zipcode" value="<?= htmlspecialchars((string)$user['zipcode']) ?>" />

        <label for="city">City</label>
        <input type="text" id="city" name="city" value="<?= htmlspecialchars((string)$user['city']) ?>" />

        <button type="submit">Save changes</button>
    </form>
</main>

<?php include ROOT_PATH.'/common/footer.php'; ?>