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
    <h2 class="release">New Anime Releases</h2>
    <main>
    <?php $counter = 0; ?>
    <?php foreach ($animes as $anime): ?>
        <?php if ($counter >= 4) break; ?>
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
        <?php $counter++; ?>
    <?php endforeach; ?>
</main>
<hr>
<h2 class="release">New Manga Releases</h2>
    <?php $counter = 0; ?>
    <?php foreach ($mangas as $manga): ?>
        <?php if ($counter >= 4) break; ?>
        <div class="card">
            <a class ="links" href="manga?id=<?php echo htmlspecialchars($manga->id); ?>">
                <img src="<?php echo htmlspecialchars($manga->cover); ?>" alt="<?php echo htmlspecialchars($manga->name); ?>">
                <h3>
                    <?php
                        $max_length = 20;
                        $name = htmlspecialchars($manga->name);
                        if (mb_strlen($name) > $max_length) {
                            $name = mb_strimwidth($name, 0, $max_length, '...');
                        }
                        echo $name;
                    ?>
                </h3>
            </a>
        </div>
        <?php $counter++; ?>
    <?php endforeach; ?>
    </div> 
  </body>
</html>