<?php

require_once "core/database/Model.php";

/**
* The Blog class
*/
class Blog extends Model {
    protected $id;
    protected $title;
    protected $content;
    protected $releaseDate;
}