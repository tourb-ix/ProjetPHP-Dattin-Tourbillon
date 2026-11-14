<!DOCTYPE html>
    <html lang="fr">
        <head>
            <meta charset="UTF-8"/>
            <title>Internet Movies Database & co</title>
            <link href="/common/common.css" rel="stylesheet" />
            <?php 
                if(!empty($link_css)){
                    echo "<link href='$link_css' rel='stylesheet' />";
                };
            ?>
        </head>
        <body>
            <header>
                <a href="/homepage/homepage.php"><img id="logo_site" src="/common/logo_site.jpg" alt="Logo représentant un rétroprojecteur gris  "/></a>
                <div id="liens_pages">
                    <a href="/homepage\homepage.php">Home</a>
                    <a href="/search/search.php">Search</a>
                    <a href="/category/category.php">Category</a>
                </div>
                <div id="account_links">
                    <a href="/login_register/register.php">Register</a>
                    <a href="/login_register/login.php">Login</a>
                    <a href="/profil/profil.php"><img id="avatar_profil" src="/profil/avatar/avatar_neutre.jpg" alt="Photo de profil neutre grise"/></a>
                </div>    
            </header>