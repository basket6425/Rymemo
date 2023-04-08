<?php

$router->define([
  // '' => 'controllers/index.php',  // by conventions all controllers are in 'controllers' folder
  '' => 'IndexController',
  'index' => 'IndexController',
  'about' => 'AboutController',
  'anime' => 'MediaController@showAnime',
  'animes' => 'MediaController@showAnimes',
  'manga' => 'MediaController@showManga',
  'mangas' => 'MediaController@showMangas',
  'blog' => 'BlogController',
  'about' => 'BlogController@about',
  'user' => 'LoginController@auth',
  'login' => 'LoginController',
  'logout' => 'LoginController@logout',
  'profile' => 'LoginController@profile'
]);
