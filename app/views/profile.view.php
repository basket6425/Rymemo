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
            $user = Users::fetchUser($_SESSION['login']); 
            echo "<img class =\"avatar\"src='" . $user->avatar . "' alt='Avatar'>";
        ?>
        </span>
        <span class="username">
            <?php 
                echo "Welcome, " . $user->getLogin() . "!";
            ?>
        </span>
    </div>
    <div class="box2_profile">
        <h2 class="favAnimes">Favorites Animes</h2>
        <?php var_dump($animes) ?>
        <?php foreach ($animes as $anime): ?>
            <div class="card">
                <a class ="links" href="anime?id=<?php echo htmlspecialchars($anime->id); ?>">
                    <img src="<?php echo htmlspecialchars($anime->cover); ?>" alt="<?php echo htmlspecialchars($anime->name); ?>">
                    <h3>
                        <?php
                            $max_length = 20;
                            $name = htmlspecialchars($anime->name);
                            if (mb_strlen($name) > $max_length) {
                                $name = mb_strimwidth($name, 0, $max_length, '...');
                            }
                            echo $name;
                        ?>
                    </h3>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="box3_profile">
        <h2 class="favAnimes">Favorites Mangas</h2>
    </div>
</div>
<div class="logout">
    <?php
        echo "<form action='logout' method='post'>";
        echo "<input type='submit' value='Logout'>";
        echo "</form>";
    ?>
</div>
  </body>
</html>
<?php
    require('partials/footer.php');
?>