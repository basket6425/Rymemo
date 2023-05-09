<?php
    $title = "Home";
    require('partials/header.php')
?>
<html>
    <hr>
    <h2 class="release">Browse Manga</h2>
    <main>
    <?php foreach ($mangas as $mangas): ?>
        <div class="card">
            <a class ="links" href="manga?id=<?php echo htmlspecialchars($mangas->id); ?>">
                <img src="<?php echo htmlspecialchars($mangas->cover); ?>" alt="<?php echo htmlspecialchars($mangas->name); ?>">
                <h3>
                    <?php
                        $max_length = 20;
                        $name = htmlspecialchars($mangas->name);
                        if (mb_strlen($name) > $max_length) {
                            $name = mb_strimwidth($name, 0, $max_length, '...');
                        }
                        echo $name;
                    ?>
                </h3>
            </a>
        </div>
    <?php endforeach; ?>
</main>
    </div> 
  </body>
</html>
<?php
    require('partials/footer.php');
?>