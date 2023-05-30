<?php
    $title = "Home";
    require('partials/header.php')
?>
<html>
  <head>
    <hr>
    <h1 class="release"><?php echo htmlentities($manga->name); ?></h1>
    <div class="main-body">
      <div class="left">
              <div class ="card">
                <img src="<?php echo htmlentities($manga->cover); ?>" alt="<?php echo htmlentities($manga->name); ?>">
              </div>
              <form action="add_manga?id=<?php echo urlencode($manga->id); ?>" method="post">
                <input type="hidden" name="manga_id" value="<?php echo $manga->id; ?>">
                <input type="hidden" name="owner_id" value="<?php echo $user->id ?>">
                <select name="status" class="combobox">
                    <option value="MRE">Reading</option>
                    <option value="MCO">Completed</option>
                    <option value="MON">On-hold</option>
                    <option value="MDR">Dropped</option>
                    <option value="MPR">Plan to read</option>
                </select>
                <select name="user_score" class="combobox">
                  <?php for ($i = 1; $i <= 10; $i++): ?>
                      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                  <?php endfor; ?>
                </select>
                <button type="submit" class="add-button">Add</button>
          </form>
      </div>
      <div class="right">
          <p class="synopsis"><?php echo htmlentities($manga->synopsis); ?></p>
          <p>Release Date: <?php echo htmlentities($manga->releaseDate); ?></p>
              <p>User Score: <?php echo htmlentities($manga->score); ?></p>
              <p>Author: <?php echo htmlentities($manga->author); ?></p>
              <p>Genre: <?php echo htmlentities($manga->genre); ?></p>
      </div>
    </div>
  </body>
</html>
<?php
    require('partials/footer.php');
?>