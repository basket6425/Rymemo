<?php

require_once "app/models/Users.php";


class LoginController {
	
	public function index()
	{
        //manual user insert
        $login = 'surox';
        $password = 'password';
		$avatar = 'https://i.imgur.com/pP9e5Yh.jpg';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $db = new PDO('mysql:host=localhost;dbname=rymemo', 'sami', 'admin');
        $stmt = $db->prepare("INSERT INTO Users (login, password, avatar) VALUES (:login, :password, :avatar)");
        $stmt->bindParam(':login', $login);
        $stmt->bindParam(':password', $hashed_password);
		$stmt->bindParam(':avatar', $avatar);
        $stmt->execute();


		return Helper::view("login");
	}

    public function auth() 
	{
        if (isset($_POST['username']) && isset($_POST['password'])) 
		{
			$user = Users::fetchUser($_POST['username']);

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
        $user = Users::fetchUser($_SESSION['login']);
        if ($user)
        {
            return Helper::view("profile");
        }
        else {
            Helper::session('error', 'Please login first.');
            Helper::redirect('login');
        }
        
    }
}