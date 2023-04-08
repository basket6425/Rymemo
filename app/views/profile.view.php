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
    <div class="profile">
    <?php 
      $user = Users::fetchUser($_SESSION['login']);
      echo "<img class =\"avatar\"src='" . $user->avatar . "' alt='Avatar'>"; ?>
    <span class="username">
      <?php 
      $user = Users::fetchUser($_SESSION['login']);
      echo "Welcome, " . $user->getLogin() . "!";
      ?>
      </span>
      <?php
          echo "<form action='logout' method='post'>";
          echo "<input type='submit' value='Logout'>";
          echo "</form>";
      ?>


    </div>
</div>
    </div> 
  </body>
</html>