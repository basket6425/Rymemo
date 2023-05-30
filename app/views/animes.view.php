<?php
    $title = "Home";
    require('partials/header.php');
?>
<html>
  <head>
    <hr>
    <h2 class="release">Browse Animes</h2>
    <main>
    <?php foreach ($animes as $anime): ?>
        <div class="card">
            <a class ="links" href="anime?id=<?php echo htmlentities($anime->id); ?>">
                <img src="<?php echo htmlentities($anime->cover); ?>" alt="<?php echo htmlentities($anime->name); ?>">
                <h3>
                    <?php
                        $max_length = 20;
                        $name = htmlentities($anime->name);
                        if (mb_strlen($name) > $max_length) {
                            $name = mb_strimwidth($name, 0, $max_length, "...");
                        }
                        echo $name;
                    ?>
                </h3>
            </a>
        </div>
    <?php endforeach; ?>
</main>
    </div> 
<?php
    require('partials/footer.php');
?>