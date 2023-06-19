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



}