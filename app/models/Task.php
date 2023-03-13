<?php

/**
* The Task class
*/
class Task
{
    // Attributes
	private $description;

	private $completed;

	private $deadline;

    // Constructor
    function __construct($des="", $compl=false, $deadl="")
    {
        $this->description = $des;
        $this->completed = $compl;
        $this->deadline = $deadl;
    }

    // Getters and Setters
	public function getDescription()
	{
		return $this->description;
	}

    public function setDescription($value)
    {
        $this->description = $value;
    }

    public function setDeadline($value)
    {
        $this->deadline = $value;
    }

	public function isComplete()
	{
		return $this->completed;
	}

	public function setCompleted($value){
		$this->completed = $value;
	}


    // Method useful for the view
    public function asHTMLTableRow()
	{
	    $str = "";

        // initalize $checked as an empty string
		$checked = "";

		$str .= "<tr>\n";
		$str .= "<td>";
		if($this->completed == true)
		{
            $checked = "checked";

			$str .= "<strike>" . htmlentities($this->description) . "</strike>";
		}
		else
		{
			$str .= htmlentities($this->description);
		}
		$str .= "</td>";

		$str .= "<td>"
			. "<input type=\"checkbox\" disabled=\"disabled\" $checked>"
			. "</td>";

		$str .= "<td>";
		$date = strtotime($this->deadline);
		$str .= date("j F Y", $date);
		$str .= "</td>";
		$str .= "</tr>\n";

		return $str;
	}

}
