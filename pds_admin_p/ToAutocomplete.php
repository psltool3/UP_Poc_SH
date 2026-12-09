<?php

require('util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');

if(!SessionCheck()){
	return;
}

$month = $_POST['month'];
$parts = explode('_', $month);

$month = $parts[0] ?? '';
$year = $parts[1] ?? '';
$stmt = mysqli_prepare($con, "SELECT * FROM optimised_table WHERE month = ? AND year = ?");
mysqli_stmt_bind_param($stmt, "ss", $month, $year);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$numrow = mysqli_num_rows($result);
$id = "";
if($numrow>0){
	$row = mysqli_fetch_assoc($result);
	$id = $row['id'];
}

$tablename = "optimiseddata_".$id;

 ?>

<div id="to-autocomplete-options" style="display:none" aria-hidden="true">
<?php
$query = "SELECT to FROM districts";
$result = mysqli_query($con,$query);
if ($result) {
	while($row = mysqli_fetch_array($result)){
		echo '<span data-name="' . htmlspecialchars((string)($row['name'] ?? ''), ENT_QUOTES, 'UTF-8') . '"></span>';
	}
}
?>
</div>
<script>
(function () {
	var x = document.getElementById("to");
	var container = document.getElementById("to-autocomplete-options");
	if (!x || !container) return;
	var items = container.getElementsByTagName("span");
	for (var i = 0; i < items.length; i++) {
		var name = items[i].getAttribute("data-name");
		if (name !== null) {
			var option = document.createElement("option");
			option.text = name;
			option.value = name;
			x.add(option);
		}
	}
	container.parentNode.removeChild(container);
})();
</script>
