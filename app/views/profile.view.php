<?php
    $title = "Home";
    require('partials/header.php')
?>
<html>
    <hr>
    <div class="profile">
    <div class="box1_profile">
        <span>
        <?php 
            $user = Users::fetchWhere($_SESSION['login'], 'login'); 
            echo "<img class =\"avatar\"src='" . $user->avatar . "' alt='Avatar'>";
        ?>
        </span>
        <div class="logout">
        <?php
            echo "<form action='logout' method='post'>";
            echo "<input type='submit' value='Logout'>";
            echo "</form>";
        ?>
        </div>
        <span class="username">
            <?php 
                echo "Welcome, " . $user->getLogin() . "!";
            ?>
        </span>
    </div>
    
        
    <div class="box2_profile">
        <h2 class="favAnimes">Favorites Animes</h2>
        <?php if (!empty($animes)): ?>
            <?php $anime = $animes; ?>
            <div class="card favorite-cover">
                <a class="links" href="anime?id=<?php echo urlencode($anime->id); ?>">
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
        <?php else: ?>
            <p>No favorite manga found.</p>
        <?php endif; ?>
    </div>

    <div class="box3_profile">
        <h2 class="favAnimes">Favorites Mangas</h2>
        <?php if (!empty($mangas)): ?>
            <?php $manga = $mangas; ?>
            <div class="card favorite-cover">
                <a class="links" href="manga?id=<?php echo urlencode($manga->id); ?>">
                    <img src="<?php echo htmlentities($manga->cover); ?>" alt="<?php echo htmlentities($manga->name); ?>">
                    <h3>
                        <?php
                        $max_length = 20;
                        $name = htmlentities($manga->name);
                        if (mb_strlen($name) > $max_length) {
                            $name = mb_strimwidth($name, 0, $max_length, "...");
                        }
                        echo $name;
                        ?>
                    </h3>
                </a>
            </div>
        <?php else: ?>
            <p>No favorite manga found.</p>
        <?php endif; ?>
    </div>

  </body>
</html>
<?php
    require('partials/footer.php');
?>