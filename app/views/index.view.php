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
        <li><a class ="links" href="/<?php echo App::get('config')['install_prefix']?>/user">My Profile</a></li>
      </ul>
    </nav>
    <hr>
    <h2 class="release">New Anime Releases</h2>
    <main>

        <?php foreach ($animes as $anime): ?>
        <div class="card">
            <a class ="links" href="anime?id=<?php echo htmlspecialchars($anime->id); ?>">
                <img src="<?php echo htmlspecialchars($anime->cover); ?>" alt="<?php echo htmlspecialchars($anime->name); ?>">
                <h3><?php echo htmlspecialchars($anime->name); ?></h3>
            </a>
        </div>
    <?php endforeach; ?>
    </main>
    <hr>
    <h2 class="release">New Manga Releases</h2>
    <?php foreach ($mangas as $manga): ?>
        <div class="card">
            <a class ="links" href="manga?id=<?php echo htmlspecialchars($manga->id); ?>">
                <img src="<?php echo htmlspecialchars($manga->cover); ?>" alt="<?php echo htmlspecialchars($manga->name); ?>">
                <h3><?php echo htmlspecialchars($manga->name); ?></h3>
            </a>
        </div>
    <?php endforeach; ?>
    </div> 
  </body>
</html>