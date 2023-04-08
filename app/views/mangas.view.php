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