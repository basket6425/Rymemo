<?php

require_once "core/database/Model.php";

/**
* The Manga class
*/
class Manga extends Model {
    protected $id;
    protected $name;
    protected $synopsis;
    protected $releaseDate;
    protected $score;
    protected $author;
    protected $genre;
    protected $length;
    protected $status;
    protected $cover;
}