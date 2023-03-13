<?php
    $title = "Task page";
    require('partials/header.php');
?>

<main>
    <h1>My tasks</h1>
    <table>
      <tr>
        <th>What</th>
        <th>Completed</th>
        <th>Deadline</th>
      </tr>

    <?php foreach ($tasks as $task) {
    	echo $task->asHTMLTableRow();
    }?>
    </table>

    <a href="add_task">Add Task</a>

</main>
<br>

<?php require('partials/footer.php'); ?>
