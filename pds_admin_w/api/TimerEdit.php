<?php

require('../util/Connection.php');
require('../util/SessionFunction.php');

if(!SessionCheck()){
	return;
}

require('Header.php');

$date = $_POST['date'];
$time = $_POST['time'];

$stmt = mysqli_prepare($con, "UPDATE timer SET deadline_date=?, deadline_time=? WHERE 1");
if ($stmt) {
	mysqli_stmt_bind_param($stmt, "ss", $date, $time);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);
}
mysqli_close($con);

echo "<script>window.location.href = '../Timer.php';</script>";

?>
<?php require('Fullui.php');  ?>