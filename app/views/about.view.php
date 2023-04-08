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
    <h2 class="release">About us</h2>
    <main>
        <?php
        echo "<div class=\"article-content\">";
        echo "<p>Welcome to our anime and manga database site! We are a group of passionate fans who have come together to create a comprehensive resource for all things anime and manga.</p>";
        echo "<p>Our goal is to provide accurate and up-to-date information on all your favorite series, as well as a platform for fans to connect and share their love for this amazing medium.</p>";
        echo "<p>Thank you for visiting our site and being a part of our community!</p>";
        echo '</div>';
    ?>
  </main>
    </div> 
  </body>
</html>