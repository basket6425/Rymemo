<?php

require_once "app/models/Anime.php";
require_once "app/models/Manga.php";

class MediaController
{
    public function index()
    {
            $anime = Anime::fetchId($_GET['id']);

            if($anime == null)
            {
                throw new Exception("MEDIA NOT FOUND.", 1);
            }

            return Helper::view("anime",[
                'anime' => $anime
            ]);    
    }

    public function showAnime()
    {
        $anime = Anime::fetchId($_GET['id']);

            if($anime == null)
            {
                throw new Exception("MEDIA NOT FOUND.", 1);
            }

            return Helper::view("anime",[
                'anime' => $anime
            ]);    
    }

    public function showManga()
    {
        $manga = Manga::fetchId($_GET['id']);

            if($manga == null)
            {
                throw new Exception("MEDIA NOT FOUND.", 1);
            }

            return Helper::view("manga",[
                'manga' => $manga
            ]);    
    }

    public function showAnimes()
    {
        $animes = Anime::fetchAll();

            if($animes == null)
            {
                throw new Exception("MEDIA NOT FOUND.", 1);
            }

            return Helper::view("animes",[
                'animes' => $animes
            ]); 
    }

    public function showMangas()
    {
        $mangas = Manga::fetchAll();

            if($mangas == null)
            {
                throw new Exception("MEDIA NOT FOUND.", 1);
            }

            return Helper::view("mangas",[
                'mangas' => $mangas
            ]); 
    }

}
