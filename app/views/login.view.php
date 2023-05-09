<?php
    $title = "Home";
    require('partials/header.php')
?>
<html>
  <head>
    <hr>
    <h2 class="release">Login</h2>
    <main>
        <?php
            echo "<form class='form-login' action='user' method='post'>";
            echo "<label for='username'>Username:</label>";
            echo "<input type='text' id='username' name='username'><br>";
            echo "<label for='password'>Password:</label>";
            echo "<input type='password' id='password' name='password'><br>";
            echo "<input type='submit' value='Login'>";
            echo "</form>";
        ?>
  </main>
    </div> 
  </body>
</html>
<?php
    require('partials/footer.php');
?>