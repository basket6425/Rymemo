<?php

require 'core/Router.php';
require 'core/Request.php';
require 'core/App.php';
require 'core/database/Connection.php';
require 'helpers/Helper.php';

App::load_config("config.php");

App::set('css', 'http://' . $_SERVER['HTTP_HOST'] . '/' . App::get('config')['install_prefix'] . '/public/css/');
App::set('js', 'http://' . $_SERVER['HTTP_HOST'] . '/' . App::get('config')['install_prefix'] . '/public/js/');
App::set('img', 'http://' . $_SERVER['HTTP_HOST'] . '/' . App::get('config')['install_prefix'] . '/public/img/');


App::set('dbh', Connection::make(App::get('config')['database']));

session_start();
