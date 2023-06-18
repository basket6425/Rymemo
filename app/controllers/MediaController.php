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
            $hasAnime = Anime::hasAnime($user->id, $anime->id);

            return Helper::view("anime",[
                'anime' => $anime,
                'user' => $user,
                'hasAnime' => $hasAnime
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
            $hasManga = Manga::hasManga($user->id, $manga->id);

            return Helper::view("manga",[
                'manga' => $manga,
                'user' => $user,
                'hasManga' => $hasManga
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

    public function addAnimeToList()
    {
        $anime_id = $_POST['anime_id'];
        $user_score = $_POST['user_score'];
        $status = $_POST['status'];
        $owner_id = $_POST['owner_id'];

        $anime_id = (int)$anime_id;

        $hasAnime = Anime::hasAnime($owner_id, $anime_id);

        if (!is_int($anime_id)) {
            Helper::session('error', 'invalid anime id.');
        }

        if (isset($_SESSION['login']) && !empty($_SESSION['login'])) {
            $db = App::get('dbh');

            if ($hasAnime) {
                // Update the anime
                $stmt = $db->prepare("UPDATE AnimeList SET user_score = ?, status = ? WHERE anime_id = ? AND owner_id = ?");
                $stmt->bindParam(1, $user_score);
                $stmt->bindParam(2, $status);
                $stmt->bindParam(3, $anime_id);
                $stmt->bindParam(4, $owner_id);
            } else {
                // Insert the anime
                $stmt = $db->prepare("INSERT INTO AnimeList (anime_id, user_score, status, owner_id) VALUES (?, ?, ?, ?)");
                $stmt->bindParam(1, $anime_id);
                $stmt->bindParam(2, $user_score);
                $stmt->bindParam(3, $status);
                $stmt->bindParam(4, $owner_id);
            }

            // Execute
            if ($stmt->execute()) {
                Helper::redirect('index');
            } else {
                Helper::session('error', $stmt->error);
            }
            
            $anime = Anime::fetchId($_GET['id']);
            $user = Users::fetchWhere($_SESSION['login'], 'login');
            return Helper::view("anime", [
                'anime' => $anime,
                'user' => $user,
            ]);
        } else {
            Helper::session('error', 'Please login first.');
            $anime = Anime::fetchId($_GET['id']);
            return Helper::view("anime", [
                'anime' => $anime
            ]);
        }
    }


    public function addMangaToList()
    {
        $manga_id = $_POST['manga_id'];
        $user_score = $_POST['user_score'];
        $status = $_POST['status'];
        $owner_id = $_POST['owner_id'];
    
        $manga_id = (int)$manga_id;
        $hasManga = Manga::hasManga($owner_id, $manga_id);
    
        if (!is_int($manga_id)) {
            Helper::session('error', 'invalid manga id.');
        }
    
        if (isset($_SESSION['login']) && !empty($_SESSION['login'])) {
            $db = App::get('dbh');
    
            if ($hasManga) {
                // Update the manga
                $stmt = $db->prepare("UPDATE MangaList SET user_score = ?, status = ? WHERE manga_id = ? AND owner_id = ?");
                $stmt->bindParam(1, $user_score);
                $stmt->bindParam(2, $status);
                $stmt->bindParam(3, $manga_id);
                $stmt->bindParam(4, $owner_id);
            } else {
                // Insert the manga
                $stmt = $db->prepare("INSERT INTO MangaList (manga_id, user_score, status, owner_id) VALUES (?, ?, ?, ?)");
                $stmt->bindParam(1, $manga_id);
                $stmt->bindParam(2, $user_score);
                $stmt->bindParam(3, $status);
                $stmt->bindParam(4, $owner_id);
            }
    
            // Execute
            if ($stmt->execute()) {
                Helper::redirect('index');
            } else {
                Helper::session('error', $stmt->error);
            }
            
            $manga = Manga::fetchId($_GET['id']);
            $user = Users::fetchWhere($_SESSION['login'], 'login');
            return Helper::view("manga", [
                'manga' => $manga,
                'user' => $user,
            ]);
        } else {
            Helper::session('error', 'Please login first.');
            $manga = Manga::fetchId($_GET['id']);
            return Helper::view("manga", [
                'manga' => $manga,
            ]);
        }
    }

    public function deleteMangaFromList()
    {
        $manga_id = $_POST['manga_id'];
        $owner_id = $_POST['owner_id'];

        $manga_id = (int)$manga_id;
        $hasManga = Manga::hasManga($owner_id, $manga_id);

        if (isset($_SESSION['login']) && !empty($_SESSION['login'])) {
            if ($hasManga) {
                $db = App::get('dbh');
                $stmt = $db->prepare("DELETE FROM MangaList WHERE manga_id = ? AND owner_id = ?");
                $stmt->bindParam(1, $manga_id);
                $stmt->bindParam(2, $owner_id);
                if ($stmt->execute()) {
                    Helper::redirect('index');
                } else {
                    Helper::session('error', $stmt->error);
                }
            } else {
                Helper::session('error', 'Manga does not exist in the list.');
            }
        }
    }

    public function deleteAnimeFromList()
    {
        $anime_id = $_POST['anime_id'];
        $owner_id = $_POST['owner_id'];

        $anime_id = (int)$anime_id;
        $hasAnime = Anime::hasAnime($owner_id, $anime_id);

        if (isset($_SESSION['login']) && !empty($_SESSION['login'])) {
            if ($hasAnime) {
                $db = App::get('dbh');
                $stmt = $db->prepare("DELETE FROM AnimeList WHERE anime_id = ? AND owner_id = ?");
                $stmt->bindParam(1, $anime_id);
                $stmt->bindParam(2, $owner_id);
                if ($stmt->execute()) {
                    $_SESSION['notification'] = 'The anime has been deleted from your list.';
                    $data = json_decode(file_get_contents('php://input'), true);
                    $animeId = $data['animeId'];
                } else {
                    Helper::session('error', $stmt->error);
                }
            } else {
                Helper::session('error', 'Anime does not exist in the list.');
            }
        }
        http_response_code(200);
        Helper::redirect('get_notification');
    }

// Example endpoint to retrieve the notification message
    public function getNotification()
    {
        if (isset($_SESSION['notification'])) {
            $message = $_SESSION['notification'];
            unset($_SESSION['notification']); // Clear the notification from the session
            Helper::jsonResponse(['success' => true, 'message' => $message]);
            Helper::redirect('index');
        } else {
            Helper::jsonResponse(['success' => false, 'message' => 'No notification found']);
        }
    }







    


}
