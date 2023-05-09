<?php
    $title = "Home";
    require('partials/header.php')
?>
<html>
    <hr>
    <h1 class="release"><?php echo htmlspecialchars($anime->name); ?></h1>
<div class="main-body">
    <div class="left">
        <div class ="card">
            <img src="<?php echo htmlspecialchars($anime->cover); ?>" alt="<?php echo htmlspecialchars($anime->name); ?>">
        </div>
        <form action="add_anime?id=<?php echo htmlspecialchars($anime->id); ?>" method="post">
            <input type="hidden" id ="anime_id" name="anime_id" value="<?php echo $anime->id; ?>">
            <input type="hidden" name="owner_id" value="<?php echo $user->id ?>">
            <select name="status" class="combobox">
                <option value="AWA">Watching</option>
                <option value="ACO">Completed</option>
                <option value="AON">On-hold</option>
                <option value="ADR">Dropped</option>
                <option value="APW">Plan to watch</option>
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
        <p class="synopsis"><?php echo htmlspecialchars($anime->synopsis); ?></p>
        <p>Release Date: <?php echo htmlspecialchars($anime->releaseDate); ?></p>
        <p>User Score: <?php echo htmlspecialchars($anime->user_score); ?></p>
        <p>Studio: <?php echo htmlspecialchars($anime->studio); ?></p>
        <p>Genre: <?php echo htmlspecialchars($anime->genre); ?></p>
        <p>Length: <?php echo htmlspecialchars($anime->length); ?> episodes</p>
    </div>
</div>
    </div> 
  </body>
</html>
<?php
    require('partials/footer.php');
?>