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

    public static function fetchUserId($id)
    {
        // ASSUMPTION
        //    - $id was validated by the caller

        $dbh = App::get('dbh');

        // prepared statement with positionnal parameters
        $statement = $dbh->prepare("SELECT Manga.* FROM MangaList JOIN Manga ON MangaList.manga_id = Manga.id WHERE MangaList.owner_id =?");
        $statement->setFetchMode(PDO::FETCH_CLASS, get_called_class());
        $statement->execute([$id]);
        return $statement->fetch();
    }
}