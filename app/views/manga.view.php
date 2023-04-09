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
    <h1 class="release"><?php echo htmlspecialchars($manga->name); ?></h1>
    <div class="main-body">
      <div class="left">
              <div class ="card">
                <img src="<?php echo htmlspecialchars($manga->cover); ?>" alt="<?php echo htmlspecialchars($manga->name); ?>">
              </div>
              <form action="add_manga?id=<?php echo htmlspecialchars($manga->id); ?>" method="post">
                <input type="hidden" name="manga_id" value="<?php echo $manga->id; ?>">
                <input type="hidden" name="owner_id" value="<?php echo $user->id ?>">
                <select name="status" class="combobox">
                    <option value="MRE">Reading</option>
                    <option value="MCO">Completed</option>
                    <option value="MON">On-hold</option>
                    <option value="MDR">Dropped</option>
                    <option value="MPR">Plan to read</option>
                </select>
                <select name="user_score" class="combobox">
                  <?php for ($i = 1; $i <= 10; $i++): ?>
                      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                  <?php endfor; ?>
                </select>
                <button type="submit" class="add-button">Add</button>
          </form>
      </div>
      <div class="right">
          <p class="synopsis"><?php echo htmlspecialchars($manga->synopsis); ?></p>
          <p>Release Date: <?php echo htmlspecialchars($manga->releaseDate); ?></p>
              <p>User Score: <?php echo htmlspecialchars($manga->score); ?></p>
              <p>Author: <?php echo htmlspecialchars($manga->author); ?></p>
              <p>Genre: <?php echo htmlspecialchars($manga->genre); ?></p>
      </div>
    </div>
    
  </body>
</html>