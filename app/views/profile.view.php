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
        <li><a class ="links" href="/<?php echo App::get('config')['install_prefix']?>/profile">My profile</a></li>
      </ul>
    </nav>
    <hr>
    <div class="profile">
        <div class="box1_profile"> <!-- partie pour afficher l avatar et le nom d utilisateur-->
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
        <div class="box2_profile"> <!-- partie pour afficher la liste des animes-->
            <h2 class="favAnimes">Favorites Animes</h2>
            
        </div>
        <div class="box3_profile"> <!-- partie pour afficher la liste des mangas-->
            <h2 class="favAnimes">Favorites Mangas</h2>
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