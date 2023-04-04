<?php

require_once "app/models/Anime.php";
require_once "app/models/Manga.php";

class IndexController
{
    public function index()
    {
            $animes = Anime::fetchAll();
            $mangas = Manga::fetchAll();

            if($animes == null || $mangas == null)
            {
                throw new Exception("MEDIA NOT FOUND.", 1);
            }

            return Helper::view("index",[
                'animes' => $animes, 'mangas' => $mangas
            ]);    
    }

}
