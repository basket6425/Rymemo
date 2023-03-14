<?php
    $title = "Task page";
    require('partials/header.php');
?>

<main>
    <h1>Selected Task</h1>
    <table>
      <tr>
        <th>Id</th>
        <th>What</th>
        <th>Completed</th>
        <th>Deadline</th>
        <th>Edit</th>
      </tr>

    <tr><?= $currentTask->asHTMLTableRowWithEdit(); ?></tr>
    </table>

    <p>
        <a href="tasks">Show all tasks</a>
    </p>
</main>
<br>

<?php require('partials/footer.php'); ?>
