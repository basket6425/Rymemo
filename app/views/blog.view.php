<?php
    $title = "Home";
    require('partials/header.php')
?>
<html>
  <head>
    <hr>
    <h2 class="release">Blog</h2>
    <main>
        <?php foreach ($articles as $article) {
            echo '<h2>' . htmlspecialchars($article->title) . '</h2>';
            echo '<div class="article-content">';
            echo '<p>' . htmlspecialchars($article->content) . '</p>';
            echo '<i><p>Published on: ' . htmlspecialchars($article->releaseDate) . '</p></i>';
            echo '</div>';
        } ?>
  </main>
    </div> 
  </body>
</html>
<?php
    require('partials/footer.php');
?>