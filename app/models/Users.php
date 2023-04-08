<?php

require_once "core/database/Model.php";

/**
* The Users class
*/
class Users extends Model {
    protected $id;
    protected $login;
    protected $password;
    protected $avatar;

    public function getId()
	{
		return $this->id;
	}


    public function getLogin()
	{
		return $this->login;
	}

    public function getPassword()
	{
		return $this->password;
	}

    public static function fetchUser($login)
    {
        $dbh = App::get('dbh');

        // prepared statement with positionnal parameters
        $statement = $dbh->prepare("SELECT * FROM " . strtolower(get_called_class()) . " WHERE login=?");
        $statement->setFetchMode(PDO::FETCH_CLASS, get_called_class());
        $statement->execute([$login]);
        return $statement->fetch();
    }



}