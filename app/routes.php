<?php

$router->define([
  // '' => 'controllers/index.php',  // by conventions all controllers are in 'controllers' folder
  '' => 'IndexController',
  'index' => 'IndexController',
  'about' => 'AboutController',
  'add_anime' => 'MediaController@addAnimeToList',
  'delete_anime' => 'MediaController@deleteAnimeFromList',
  'add_manga' => 'MediaController@addMangaToList',
  'delete_manga' => 'MediaController@deleteMangaFromList',
  'get_notification' => 'MediaController@getNotification',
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
