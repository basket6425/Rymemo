<!DOCTYPE html>
<html lang="en">
   <head>
      <title><?= htmlentities($title) ?></title>
      <meta charset="utf-8">
      <link rel="stylesheet" href="public/css/my_table_style.css">
   </head>

   <body>
   <?php
      if (isset($_SESSION['message'])) {
         echo "<span>", htmlentities($_SESSION['message']), "</span>";
         unset($_SESSION['message']);
      }
      if (isset($_SESSION['error'])) {
         echo '<span style="background-color: red;">', htmlentities($_SESSION['error']), "</span>";
         unset($_SESSION['error']);
      }
    ?>
