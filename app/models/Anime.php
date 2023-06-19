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

    public static function fetchUserId($id)
    {
        // ASSUMPTION
        //    - $id was validated by the caller

        $dbh = App::get('dbh');

        // prepared statement with positionnal parameters
        $statement = $dbh->prepare("SELECT Anime.* FROM AnimeList JOIN Anime ON AnimeList.anime_id = Anime.id WHERE AnimeList.owner_id =?");
        $statement->setFetchMode(PDO::FETCH_CLASS, get_called_class());
        $statement->execute([$id]);
        return $statement->fetch();
    }

    public static function hasAnime($userid, $animeid)
    {
        $dbh = App::get('dbh');

        $statement = $dbh->prepare("SELECT COUNT(*) FROM AnimeList WHERE anime_id = ? AND owner_id = ?");
        $statement->execute([$animeid, $userid]);

        $count = $statement->fetchColumn();

        return $count > 0;
    }

}