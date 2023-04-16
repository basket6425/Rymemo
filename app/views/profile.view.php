<?php
    $title = "Home";
    require('partials/header.php')
?>
<html>
  <head>
    <title>Rymemo Media Manager</title>
    <link rel="stylesheet" href="styles.css">
  </head>
  <body>
    <div class="logo-main">
      <header class="logo">
        <img src="https://i.imgur.com/bkqYiJU.png" alt="Logo">
      </header>
    </div>
  <div class="container">
    <nav class="navbar">
      <ul>
        <li><a class ="links" href="/<?php echo App::get('config')['install_prefix']?>/index">Home</a></li>
        <li><a class ="links" href="/<?php echo App::get('config')['install_prefix']?>/animes">Anime</a></li>
        <li><a class ="links" href="/<?php echo App::get('config')['install_prefix']?>/mangas">Manga</a></li>
        <li><a class ="links" href="/<?php echo App::get('config')['install_prefix']?>/blog">Blog</a></li>
        <li><a class ="links" href="/<?php echo App::get('config')['install_prefix']?>/about">About</a></li>
        <li><a class ="links" href="/<?php echo App::get('config')['install_prefix']?>/profile">My Profile</a></li>
      </ul>
    </nav>
    <hr>
    <div class="profil">
        <div class="box1_profil"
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
        <div class="box2_profil">
            <h2 class="release">Browse Animes</h2>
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
        <div class="box3_profil">
            <h2 class="release">Browse Mangas</h2>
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