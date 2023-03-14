<?php

require "core/database/Model.php";

/**
* The Task class
*/
class Task extends Model {
    // Attributes (for magic setters and getters, but not only)
    protected $id;
    protected $description;
    protected $completed;
    protected $deadline;

    // Method useful for the view
    // (caller now responsible for the row <tr>...</tr> itself)
    public function asHTMLTableRow()
	{
	    $str = "";

        // initalize $checked as an empty string
		$checked = "";

        $str .= "<td>";
        $str .= "<a href=\"task?id=" . urlencode($this->id) . "\">" . htmlentities($this->id) . "</a>";
        $str .= "</td>";

		$str .= "<td>";
		if($this->completed == true)
		{
            $checked = "checked";

                        // better with CSS 
			$str .= "<strike>" . htmlentities($this->description) . "</strike>";
		}
		else
		{
			$str .= htmlentities($this->description);
		}
		$str .= "</td>";

		$str .= "<td>"
			. '<input type="checkbox" disabled="disabled"' . $checked . ">"
			. "</td>";

		$str .= "<td>";
		$date = strtotime($this->deadline);
		$str .= date("j F Y", $date);
		$str .= "</td>";

		return $str;
	}

    public function asHTMLTableRowWithEdit()
    {
        $str = $this->asHTMLTableRow();
        $str .= '<td><a href="update_task?id=' . urlencode($this->id) .'">&#9998;</a></td>';
        return $str;
    }
}
