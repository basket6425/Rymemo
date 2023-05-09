<!DOCTYPE html>
<html lang="en">
   <head>
      <title><?= htmlentities($title) ?></title>
      <meta charset="utf-8">
      <link rel="stylesheet" href="public/css/styles.css">
      <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet">
   </head>

   <body>
   <?php
      if (isset($_SESSION['message'])) {
         echo "<span>", htmlentities($_SESSION['message']), "</span>";
         unset($_SESSION['message']);
      }
      if (isset($_SESSION['error'])) {
         echo '<span style="background-color: red;">', htmlentities($_SESSION['error']), "</span>";
         unset($_SESSION['error']);
      }
    ?>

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
