<?php
    $title = "Home";
    require('partials/header.php')
?>
<html>
    <hr>
    <h1 class="release"><?php echo htmlentities($anime->name); ?></h1>
    <div class="main-body">
        <div class="left">
            <div class="card">
                <img src="<?php echo htmlentities($anime->cover); ?>" alt="<?php echo htmlentities($anime->name); ?>">
                <form action="add_anime?id=<?php echo urlencode($anime->id); ?>" method="post">
                    <input type="hidden" id="anime_id" name="anime_id" value="<?php echo $anime->id; ?>">
                    <input type="hidden" name="owner_id" value="<?php echo $user->id ?>">
                    <div class="combobox-container">
                        <select name="status" class="combobox">
                            <option value="AWA">Watching</option>
                            <option value="ACO">Completed</option>
                            <option value="AON">On-hold</option>
                            <option value="ADR">Dropped</option>
                            <option value="APW">Plan to watch</option>
                        </select>
                        <span class="combobox-label">Status</span>
                    </div>
                    <div class="combobox-container">
                        <select name="user_score" class="combobox">
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                            <?php endfor; ?>
                        </select>
                        <span class="combobox-label"> /10 Score</span>
                    </div>
                    <?php if ($hasAnime): ?>
                        <button type="submit" class="add-button">Update</button>
                    <?php else: ?>
                        <button type="submit" class="add-button">Add</button>
                    <?php endif; ?>
                </form>
                <script src="public/js/ajax.js"></script>
                <form action="delete_anime?id=<?php echo urlencode($anime->id); ?>" method="post">
                    <?php if ($hasAnime): ?>
                                <input type="hidden" name="anime_id" value="<?php echo $anime->id; ?>">
                                <input type="hidden" name="owner_id" value="<?php echo $user->id ?>">
                                <button type="submit" class="delete-button">Delete</button>
                    <?php endif; ?>                     
                </form>
            </div>
        </div>
        <div class="right">
            <p class="synopsis"><?php echo htmlentities($anime->synopsis); ?></p>
            <p>Release Date: <?php echo htmlentities($anime->releaseDate); ?></p>
            <p>User Score: <?php echo htmlentities($anime->user_score) . ' /10'; ?></p>
            <p>Studio: <?php echo htmlentities($anime->studio); ?></p>
            <p>Genre: <?php echo htmlentities($anime->genre); ?></p>
            <p>Length: <?php echo htmlentities($anime->length); ?> episodes</p>
        </div>
    </div>

</body>
</html>
<?php
    require('partials/footer.php');
?>
