<?php
header("Content-Type: application/json; charset=UTF-8");

// Only the callback this page defines, so the response cannot carry other script
if (array_key_exists ("callback", $_GET) && $_GET['callback'] === "solveSum") {
	$callback = $_GET['callback'];
} else {
	return "";
}

$outp = array ("answer" => "15");

echo $callback . "(".json_encode($outp).")";
?>
