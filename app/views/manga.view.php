<?php
    $title = "Home";
    require('partials/header.php')
?>
<html>
  <head>
    <hr>
    <h1 class="release"><?php echo htmlspecialchars($manga->name); ?></h1>
    <div class="main-body">
      <div class="left">
              <div class ="card">
                <img src="<?php echo htmlspecialchars($manga->cover); ?>" alt="<?php echo htmlspecialchars($manga->name); ?>">
              </div>
              <form action="add_manga?id=<?php echo htmlspecialchars($manga->id); ?>" method="post">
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
          <p class="synopsis"><?php echo htmlspecialchars($manga->synopsis); ?></p>
          <p>Release Date: <?php echo htmlspecialchars($manga->releaseDate); ?></p>
              <p>User Score: <?php echo htmlspecialchars($manga->score); ?></p>
              <p>Author: <?php echo htmlspecialchars($manga->author); ?></p>
              <p>Genre: <?php echo htmlspecialchars($manga->genre); ?></p>
      </div>
    </div>
  </body>
</html>
<?php
    require('partials/footer.php');
?>