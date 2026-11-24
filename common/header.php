<!DOCTYPE html>
    <html lang="fr">
        <head>
            <meta charset="UTF-8"/>
            <title>Internet Movies Database & co</title>
            <link rel="icon" type="image/png" href="/common/logo_site_2.png">
            <link href="/common/common.css" rel="stylesheet" />
            <?php 
                if (!empty($links_css)) {
                    foreach ($links_css as $css) {
                        echo "<link href='$css' rel='stylesheet'>";
                    }
                }
            ?>
        </head>
        <body>
            <header>
                <a href="/homepage/homepage.php">
                    <img id="logo_site" src="/common/logo_site_2.png" alt="Logo représentant une bobine de film"/>
                </a>
                <div id="links_pages">
                    <a href="/homepage/homepage.php">Home</a>
                    <a href="/search/search.php">Search</a>
                    <a href="/category/categories.php">Categories</a>
                    <a href="../cart/cart.php">Cart</a>
                </div>
                <div id="account_links">
                    <!--Permet d'adapter l'affichage selon si un utilisateur est connecté ou non-->
                    <?php if (isset($_SESSION['email'])): ?>
                        <a href="/logout.php">Logout</a>
                        <a id="profile" href="/profile/profile.php"> 
                            <img id="avatar_profil" src="/profile/avatar/avatar_neutre_2.png" alt="Photo de profil neutre grise"/>
                            <p><?= htmlspecialchars($_SESSION['username']) ?></p>
                        </a>
                    <?php else: ?>
                        <a href="/login_register/register.php">Register</a>
                        <a href="/login_register/login.php">Login</a>       
                    <?php endif; ?>
                </div>    
            </header>