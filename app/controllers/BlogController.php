<?php

require_once "app/models/Blog.php";

class BlogController
{
    public function index()
    {
            $articles = Blog::fetchAll();

            if($articles == null)
            {
                throw new Exception("MEDIA NOT FOUND.", 1);
            }

            return Helper::view("blog",[
                'articles' => $articles
            ]);    
    }

    public function about()
    {
        return Helper::view("about");
    }

}
