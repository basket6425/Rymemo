<?php

$router->define([
  // '' => 'controllers/index.php',  // by conventions all controllers are in 'controllers' folder
  '' => 'IndexController',
  'index' => 'IndexController',
  'about' => 'AboutController',
  'tasks' => 'TaskController',
  'task' => 'TaskController@show',
  'add_task' => 'TaskController@showAddView',
  'parse_add_form' => 'TaskController@parseInput',
  'update_task' => 'TaskController@update',
  'parse_update_form' => 'TaskController@parseUpdate'
]);
