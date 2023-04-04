<?php

require_once "core/database/Model.php";

/**
* The Anime class
*/
class Anime extends Model {
    protected $id;
    protected $name;
    protected $synopsis;
    protected $releaseDate;
    protected $user_score;
    protected $studio;
    protected $genre;
    protected $length;
    protected $status;
    protected $cover;
}