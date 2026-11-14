<!DOCTYPE html>
    <html lang="fr">
        <head>
            <meta charset="UTF-8"/>
            <title>Internet Movies Database & co</title>
            <link rel="icon" type="image/png" href="/common/logo_site_2.png">
            <link href="/common/common.css" rel="stylesheet" />
            <link href="/login_register/login_register.css" rel="stylesheet" />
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
                <div id="liens_pages">
                    <a href="/homepage\homepage.php">Home</a>
                    <a href="/search/search.php">Search</a>
                    <a href="/category/category.php">Categories</a>
                </div>
                <div id="account_links">
                    <a href="/login_register/register.php">Register</a>
                    <a href="/login_register/login.php">Login</a>
                    <a href="/profil/profil.php">
                        <img id="avatar_profil" src="/profil/avatar/avatar_neutre_2.png" alt="Photo de profil neutre grise"/>
                    </a>
                </div>    
            </header>