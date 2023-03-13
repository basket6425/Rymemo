<?php

$router->define([
  // '' => 'controllers/index.php',  // by conventions all controllers are in 'controllers' folder
  '' => 'IndexController',
  'index' => 'IndexController',
  'about' => 'AboutController',
  'tasks' => 'TaskController',  
  'add_task' => 'TaskController@showAddView',
  'parse_add_form' => 'TaskController@parseInput'
]);
