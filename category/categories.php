<?php

session_start();

require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/database/database.php';

$links_css = ['/category/category.css', '/common/common.css'];

include ROOT_PATH . '/common/header.php';

/******************************************************************
 *              RECUPERATION DES CATEGORIES
 ******************************************************************/

$request = $pdo->query("
    SELECT *
    FROM category
    ORDER BY name
");

$categories = $request->fetchAll(PDO::FETCH_ASSOC);

?>

<main>

    <h1 class="main-title">

        Categories

    </h1>

    <div class="categories_grid">

        <?php foreach ($categories as $category): ?>

            <a
                class="category_card"
                href="category.php?id=<?= $category['id_category'] ?>">

                <?= htmlspecialchars($category['name']) ?>

            </a>

        <?php endforeach; ?>

    </div>

</main>

<?php include ROOT_PATH . '/common/footer.php'; ?>