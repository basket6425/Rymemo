<?php

require_once __DIR__ . '/../app/controllers/MediaController.php';
require_once 'vendor/autoload.php';

use PHPUnit\Framework\TestCase;

class unit_test extends TestCase

{
    public function testIndexMethodThrowsExceptionWhenAnimeNotFound()
    {
        $_GET['id'] = 123; // valeur fictive
        $mediaController = new MediaController();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('MEDIA NOT FOUND.');
        $mediaController->index();
    }

    public function testShowAnimeMethodThrowsExceptionWhenAnimeNotFound()
    {
        $_GET['id'] = 123;
        $mediaController = new MediaController();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('MEDIA NOT FOUND.');
        $mediaController->showAnime();
    }
}

