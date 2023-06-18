<?php
    $title = "Home";
    require('partials/header.php')
    
?>
<html>
  <head>
  <script src="../public/js/ajax.js"></script>
  <body onload="update('notification');">
    <hr>
    <h2 class="release">New Anime Releases</h2>
    <main>
    <?php $counter = 0; ?>
    <?php foreach ($animes as $anime): ?>
        <?php if ($counter >= 4) break; ?>
        <div class="card">
            <a class ="links" href="anime?id=<?php echo htmlentities($anime->id); ?>">
                <img src="<?php echo htmlentities($anime->cover); ?>" alt="<?php echo htmlentities($anime->name); ?>">
                <h3>
                    <?php
                        $max_length = 20;
                        $name = htmlentities($anime->name);
                        if (mb_strlen($name) > $max_length) {
                            $name = mb_strimwidth($name, 0, $max_length, "...");
                        }
                        echo $name;
                    ?>
                </h3>
            </a>
        </div>
        <?php $counter++; ?>
    <?php endforeach; ?>
</main>
<hr>
<h2 class="release">New Manga Releases</h2>
    <?php $counter = 0; ?>
    <?php foreach ($mangas as $manga): ?>
        <?php if ($counter >= 4) break; ?>
        <div class="card">
            <a class ="links" href="manga?id=<?php echo htmlentities($manga->id); ?>">
                <img src="<?php echo htmlentities($manga->cover); ?>" alt="<?php echo htmlentities($manga->name); ?>">
                <h3>
                    <?php
                        $max_length = 20;
                        $name = htmlentities($manga->name);
                        if (mb_strlen($name) > $max_length) {
                            $name = mb_strimwidth($name, 0, $max_length, "...");
                        }
                        echo $name;
                    ?>
                </h3>
            </a>
        </div>
        <?php $counter++; ?>
    <?php endforeach; ?>
    </div> 
    <div id="notification"></div>
    
    <script>
        function handleNotification(response) {
            var notificationDiv = document.getElementById('notification');
            if (response.success) {
                notificationDiv.innerText = response.message;
            } else {
                notificationDiv.innerText = 'Error: ' + response.message;
            }
        }

        // Function to periodically check for new notifications
        function checkNotification() {
            ajaxRequest('GET', '/get_notification', handleNotification);
            setTimeout(checkNotification, 500); // Check every 1s
        }

        // Start checking for notifications
        checkNotification();
    </script>
  </body>
</html>
<?php
    require('partials/footer.php');
?>