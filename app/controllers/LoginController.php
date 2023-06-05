<?php

require_once "app/models/Users.php";
require_once "app/models/Anime.php";
require_once "app/models/Manga.php";


class LoginController {
	
	public function index()
	{
		return Helper::view("login");
	}

    public function auth() 
	{
        if (isset($_POST['username']) && isset($_POST['password'])) 
		{
			$user = Users::fetchWhere($_POST['username'], 'login');
			

			if ($user) 
			{
            // Check if the password is correct
				if (password_verify($_POST['password'], $user->password)) {
					// Successful login
					session_start();
					$_SESSION['login'] = $user->getLogin();
					$_SESSION['user_id'] = $user->getId();

					Helper::redirect('profile', [ 
                        'user'  => $user
                    ]);
				} else {
					// Invalid password
					Helper::session('error', 'Wrong password.');
					Helper::redirect('login');
				}
			} 
			else 
			{
				// Invalid username
				Helper::session('error', 'Wrong username or password.');
				//Helper::dd($_POST['password']);
				Helper::redirect('login');
			}			
        }
		Helper::session('error', 'Wrong username or password.');
        Helper::redirect('login');
    }
	public function logout()
	{
		session_destroy();
        Helper::redirect('login');
	}

    public function profile()
    {
        $user = Users::fetchWhere($_SESSION['login'], 'login');
		$animes = Anime::fetchUserId($user->id);
		$mangas = Manga::fetchUserId($user->id);
		//var_dump($animes);
        if ($user)
        {
            return Helper::view("profile", [ 
				'animes'  => $animes,
				'mangas' => $mangas
			]);
        }
        else {
            Helper::session('error', 'Please login first.');
            Helper::redirect('login');
        }
        
    }
}