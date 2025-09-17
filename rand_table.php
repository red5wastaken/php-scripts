<!DOCTYPE html>
<html lang="en">
<head>
	<title></title>
	<meta name="generator" content="BBEdit 12.6" />
</head>
<body>
<form method="post" action="rand_table.php">
<table>
<tr>
<td>Number of Columns : </td>
<td>Number of Rows : </td>
</tr>
<tr>
<?php
/* takes argument col and row and builds a
	table of that size filled with random numbers
*/
$MaxRows = 50;
$MaxCol = 10;


/* first see if we have request 
POST is preferred over GET
*/
$table_html = "<table><tr><td> enter columns (max $MaxCol ) and rows (max $MaxRows) to build table of random numbers</td></tr></table>";

if ( ($_POST['cols'] > 0 && $_POST['cols'] <= $MaxCol ) && ($_POST['rows'] > 0 && $_POST['rows'] <= $MaxRows ) ) {
	$rows = $_POST['rows'];
	$cols = $_POST['cols'];
	$table_data = build_array($cols, $rows);
	$table_html = build_table($table_data);
	echo <<<_END
	<td><input type="text" name="cols" value="$cols"></td> <td><input type="text" name="rows" value="$rows"></td>
	_END;	
} elseif ( ($_GET['cols'] > 0 && $_GET['cols'] <= $MaxCol ) && ($_GET['rows'] > 0 && $_GET['rows'] <= $MaxRows )) {
	$rows = $_GET['rows'];
	$cols = $_GET['cols'];
	$table_data = build_array($cols, $rows);
	$table_html = build_table($table_data);
	echo <<<_END
	<td><input type="text" name="cols" value="$cols"></td> <td><input type="text" name="rows" value="$rows"></td>
	_END;
} else {
echo <<<_END
	<td><input type="text" name="cols"></td> <td><input type="text" name="rows"></td>
	_END;
}

echo <<<_END
</tr>
</table>
<input type="submit" name="submit" value="GO"><BR>
</form>
$table_html
_END;

function build_array ($cl, $rl) {
	// takes 2 integers greater than 1 and returns a 2 demential array of that size 
	$rand_array = array();
	// row loop
	for ($r = 0; $r < $rl; $r++) {
		$row = array();
		for($c = 0; $c < $cl; $c++) {
			$row[] = rand();
		}
		$rand_array[] = $row;
	}
	return ($rand_array);
}

function build_table (array $table_data) {
	$table_html = "<table>\n";
	foreach ($table_data as $row) {
		$table_html .= "<tr>\n";
		foreach ($row as $data){
				$table_html .= "<td>$data</td>\n";
		}
		$table_html .= "</tr>\n";
	}
	$table_html .= "</table>\n";
	return $table_html;
}

?>

<body>
</html>