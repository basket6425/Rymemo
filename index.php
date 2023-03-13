<?php

//echo $_SERVER['REQUEST_URI'];
//exit(0);

require 'core/bootstrap.php';

//print_r(App::get("config"));

$uri = Request::uri();

$router = Router::load('routes.php');

$router->direct($uri);
