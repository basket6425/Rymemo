<?php

require "app/models/Task.php";

class TaskController
{
    public function index()
    {
        // acquire the data
        $data = require "app/models/data.php";
        // sort the data and create tasks (an array of tasks)
        $tasks = $this->create_and_sort_tasks_objects($data['tasks']);

        return Helper::view("show_tasks",[
                'tasks' => $tasks,
            ]);
    }

    private function create_and_sort_tasks_objects($data)
    {
        // sort the array before the creation of objects
        Helper::key_sort($data, "id");

        // returns an array of Task objects
        return array_map(function ($row) {
                            return new Task($row['description'], $row['completed'], $row['deadline']);
                         },
                         $data);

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
                echo "Parsing the requests\n";
                Helper::dd($_POST);

                // TO COMPLETE
                $task = new Task;
            	$task->setDescription($_POST['description']); // Not escaped yet (right thing to do)
            	if(isset($_POST['completed']))
            	{
            		// echo "======= ";
            		// echo gettype($_POST['completed']);
            		// echo " =======";

            		$task->setCompleted(1); //$_POST['completed'];
            	}
            	else
            	{
            		$task->setCompleted(0);
            	}

                if($_POST['deadline'] === "")
                {
                    // date is not set - setting the current date
                    $task->setDeadline(date('Y-m-d'));
                }
                else {
                    $task->setDeadline($_POST['deadline']);
                }

                // manque: sauver et informer

            }
            else
            {
            	throw new Exception("Description can't be empty.", 1);
            }
        }
    }
}
