<?php
require_once "libs/movie.php";
require_once "templates/header.php";
?>
<div class="container">
    <?php if (isset($_GET["id"])): ?>
        <?php $movie = getMovieByIndex($_GET["id"]); ?>

        <h1><?= $movie["title"] ?></h1>
        <p><?= $movie["summary"] ?></p>
        <p>Date de sortie : <?= $movie["release_date"] ?></p>

    <?php endif; ?>
</div>
<?php require_once "templates/footer.php" ?>