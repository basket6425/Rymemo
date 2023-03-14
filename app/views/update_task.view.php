<?php
    $title = "Add New Task";
    require('partials/header.php')
?>
<h1>Update Task</h1>
<main>

    <p>
        The following form allow you to update an existing task
    </p>

    <form action="parse_update_form" method="post">
      <input type="text" name="description" value="<?= htmlentities($currentTask->description); ?>" required >
      <input type="checkbox" name="completed" <?= $currentTask->completed ? "checked" : ""; ?>>
      <input type="date" name="deadline" value="<?= htmlentities($currentTask->deadline); ?>">
      <input type="hidden" name="id" value="<?= htmlentities($currentTask->id); ?>" >
      <input type="submit" value="Submit" >
    </form>
</main>
<?php require('partials/footer.php') ?>
