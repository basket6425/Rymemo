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
    <h1 class="release"><?php echo htmlspecialchars($anime->name); ?></h1>
<div class="main-body">
    <div class="left">
        <div class ="card">
            <img src="<?php echo htmlspecialchars($anime->cover); ?>" alt="<?php echo htmlspecialchars($anime->name); ?>">
        </div>
        <form action="add_anime?id=<?php echo htmlspecialchars($anime->id); ?>" method="post">
            <input type="hidden" id ="anime_id" name="anime_id" value="<?php echo $anime->id; ?>">
            <input type="hidden" name="owner_id" value="<?php echo $user->id ?>">
            <select name="status" class="combobox">
                <option value="AWA">Watching</option>
                <option value="ACO">Completed</option>
                <option value="AON">On-hold</option>
                <option value="ADR">Dropped</option>
                <option value="APW">Plan to watch</option>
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
        <p class="synopsis"><?php echo htmlspecialchars($anime->synopsis); ?></p>
        <p>Release Date: <?php echo htmlspecialchars($anime->releaseDate); ?></p>
        <p>User Score: <?php echo htmlspecialchars($anime->user_score); ?></p>
        <p>Studio: <?php echo htmlspecialchars($anime->studio); ?></p>
        <p>Genre: <?php echo htmlspecialchars($anime->genre); ?></p>
        <p>Length: <?php echo htmlspecialchars($anime->length); ?> episodes</p>
    </div>
</div>
    
    
    </div> 
  </body>
</html>