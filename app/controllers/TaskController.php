<?php

// the logic behind exceptions is that will throw
// when data is bad, and should have been caught
// already with HTML5 input constraints

require "app/models/Task.php";

class TaskController
{
    public function index()
    {
        $tasks = Task::fetchAll();

        return Helper::view("show_tasks",[
                'tasks' => $tasks
            ]);
    }

    public function show()
    {
        if(isset($_GET["id"]) && ctype_digit($_GET["id"]))
        {
            $task = Task::fetchId($_GET["id"]);

            if($task == null)
            {
                // raising an exception maybe not the best solution
                throw new Exception("TASK NOT FOUND.", 1);
            }
        }
        else {
            throw new Exception("TASK NOT FOUND.", 1);
        }

        return Helper::view("show_task",[
                'currentTask' => $task,
            ]);
    }

    public function update()
    {
        if(isset($_GET['id']) && ctype_digit($_GET['id']))
        {
            $task = Task::fetchId($_GET["id"]);

            if($task == null)
            {
                throw new Exception("TASK NOT FOUND.", 1);
            }
        }
        else
        {
            throw new Exception("Error retrieving the task. ID is not valid", 1);
        }

        return Helper::view('update_task',[
                'currentTask' => $task,
            ]);
    }

    public function parseUpdate()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(
                isset($_POST['id']) &&
                ctype_digit($_POST['id']) &&
                isset($_POST['description']) &&
                // isset($_POST['completed']) && // a checkbox is not sent if not checked
                isset($_POST['deadline'])
                )
            {
               $task = Task::fetchId($_POST["id"]);

               if($task == null)
               {
                   throw new Exception("TASK NOT FOUND.", 1);
               }

               $task->description = $_POST['description'];
               $task->completed = isset($_POST['completed']) ? 1 : 0;
               $task->deadline = $_POST['deadline'];
               $task->update();

                Helper::session('message', 'Updated sucessfully');
            }
            else {
                throw new Exception("Some data are missing...", 1);
            }
            Helper::redirect('tasks');
        }
    }

    public function showAddView()
    {
        return Helper::view('add_task');
    }

    public function parseInput()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if(isset($_POST['description']))
            {
                $task = new Task;
            	$task->description = $_POST['description']; // Not escaped yet (right thing to do)
                $task->completed = isset($_POST['completed']) ? 1 : 0;

                if($_POST['deadline'] === "")
                {
                    // date is not set - setting the current date
                    $task->deadline = date('Y-m-d');
                }
                else {
                    $task->deadline = $_POST['deadline'];
                }

                $task->save();
                Helper::session('message', 'Created successfully');
                Helper::redirect('tasks'); 
            }
            else
            {
            	throw new Exception("Description can't be empty.", 1);
            }
        }
    }
}
