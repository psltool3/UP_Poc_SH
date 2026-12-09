<?php

require('util/Connection.php');

 ?>

<div id="district-autocomplete-options" style="display:none" aria-hidden="true">
<?php
$query = "SELECT * FROM districts ORDER BY name";
$result = mysqli_query($con, $query);
if ($result) {
	while ($row = mysqli_fetch_assoc($result)) {
		echo '<span data-name="' . htmlspecialchars((string)$row['name'], ENT_QUOTES, 'UTF-8') . '"></span>';
	}
}
?>
</div>
<script>
(function () {
	var x = document.getElementById("district");
	var container = document.getElementById("district-autocomplete-options");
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
