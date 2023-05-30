<?php

require_once "app/models/Anime.php";
require_once "app/models/Manga.php";
require_once "app/models/Users.php";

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

        if(isset($_SESSION['login']) && !empty($_SESSION['login']))
        {
            $user = Users::fetchWhere($_SESSION['login'], 'login');

            return Helper::view("anime",[
                'anime' => $anime,
                'user' => $user,
            ]);  
        }
        else 
        {
            return Helper::view("anime",[
                'anime' => $anime
            ]);  
        }
    
    }

    public function showManga()
    {
        $manga = Manga::fetchId($_GET['id']);

            if($manga == null)
            {
                throw new Exception("MEDIA NOT FOUND.", 1);
            }

        if(isset($_SESSION['login']) && !empty($_SESSION['login']))
        {
            $user = Users::fetchWhere($_SESSION['login'], 'login');

            return Helper::view("manga",[
                'manga' => $manga,
                'user' => $user,
            ]);  
        }
        else 
        {
            return Helper::view("manga",[
                'manga' => $manga
            ]);  
        }   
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

    public function addAnimeToList() {
        $anime_id = $_POST['anime_id'];
        $user_score = $_POST['user_score'];
        $status = $_POST['status'];
        $owner_id = $_POST['owner_id'];
        // Connect to the database
        //Helper::dd('id :' . $owner_id);

        $anime_id = (int) $anime_id;

        if (!is_int($anime_id)) {
            Helper::session('error', 'invalid anime id.');
        }

        if(isset($_SESSION['login']) && !empty($_SESSION['login']))
        {
            $db = App::get('dbh');
            //Helper::dd('id :' . $anime_id . ' score : ' . $user_score . ' status : ' . $status . ' owner : ' . $owner_id);
        
            // Prepare and bind
            $stmt = $db->prepare("INSERT INTO AnimeList (anime_id, user_score, status, owner_id) VALUES (?, ?, ?, ?)");
            $stmt->bindParam(1, $anime_id);
            $stmt->bindParam(2, $user_score);
            $stmt->bindParam(3, $status);
            $stmt->bindParam(4, $owner_id);
        
            // Execute
            if ($stmt->execute()) {
                Helper::redirect('index');
            } else {
                Helper::session('error', $stmt->error);
            }
            $anime = Anime::fetchId($_GET['id']);
            $user = Users::fetchWhere($_SESSION['login'], 'login');
            return Helper::view("anime",[
                'anime' => $anime,
                'user' => $user,
            ]);
        }
        else 
        {
            
            Helper::session('error', 'Please login first.');
            $anime = Anime::fetchId($_GET['id']);
            return Helper::view("anime",[
                'anime' => $anime
            ]); 
        }
        
    
    }

    public function addMangaToList() {
        $manga_id = $_POST['manga_id'];
        $user_score = $_POST['user_score'];
        $status = $_POST['status'];
        $owner_id = $_POST['owner_id'];
        // Connect to the database
        //Helper::dd('id :' . $manga_id);

        $manga_id = (int) $manga_id;

        if (!is_int($manga_id)) {
            Helper::session('error', 'invalid manga id.');
        }

        if(isset($_SESSION['login']) && !empty($_SESSION['login']))
        {
            $db = App::get('dbh');
            //Helper::dd('id :' . $anime_id . ' score : ' . $user_score . ' status : ' . $status . ' owner : ' . $owner_id);
        
            // Prepare and bind
            $stmt = $db->prepare("INSERT INTO MangaList (manga_id, user_score, status, owner_id) VALUES (?, ?, ?, ?)");
            $stmt->bindParam(1, $manga_id);
            $stmt->bindParam(2, $user_score);
            $stmt->bindParam(3, $status);
            $stmt->bindParam(4, $owner_id);
        
            // Execute
            if ($stmt->execute()) {
                Helper::redirect('index');
            } else {
                Helper::session('error', $stmt->error);
            }
            $manga = Manga::fetchId($_GET['id']);
            $user = Users::fetchWhere($_SESSION['login'], 'login');
            return Helper::view("manga",[
                'manga' => $manga,
                'user' => $user,
            ]);
        }
        else 
        {
            
            Helper::session('error', 'Please login first.');
            $manga = Manga::fetchId($_GET['id']);
            return Helper::view("manga",[
                'manga' => $manga,
            ]); 
        }
        
    
    }


}
