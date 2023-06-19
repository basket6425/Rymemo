<?php

/**
 *
 */
class Helper
{

    public static function display($data)
    {
        echo '<pre>';
        var_dump($data);
        echo '</pre>';
    }

    // dd = display & die
	public static function dd($data)
    {
		Helper::display($data);
		die();
	}

    // Dynamically require a view
    public static function view($name, $data = [])
    {
        extract($data); // La function extract importe les variables
                        // dans la table des symboles
                        // voir: http://php.net/manual/fr/function.extract.
                        // voir aussi la méthode compact()
        return require "app/views/{$name}.view.php";
    }

    public static function redirect($path)
    {
        $prefix = App::get('config')['install_prefix'];
        if ($prefix && $prefix != '')
        {
            $path = $prefix . '/' . $path;
            header("Location: /{$path}");
        }
        else{
            header("Location: /{$path}");
        }
        exit();
    }

    public static function session($type, $text)
    {
       $_SESSION[$type] = $text;
    }

    public static function url($url)
    {
        $prefix = App::get('config')['install_prefix'];
        if($prefix && $prefix != '')
        {
            return "/" . $prefix . "/" . $url;
        }
        else {
            return $url;
        }
        
    }

    public static function jsonResponse($data)
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit();
    }


}
