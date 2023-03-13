<?php

/**
 *
 */
class Helper
{

    public static function display($data){
        echo '<pre>';
        var_dump($data);
        echo '</pre>';
    }

    // dd = display & die
	public static function dd($data){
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


     /* DESCRIPTION
      * trie le tableau de tableaux associatifs $a alphanumériquement en fonction
      * de la valeur de l'élément de clé $k, modifie le tableau $a
      * (passage par référence).
      */
    public static function key_sort(&$a, $k) {
        $cmp = function($a, $b) use ($k) {
            return (strcmp($a[$k], $b[$k]));
        };

        usort($a, $cmp);
     }
}
