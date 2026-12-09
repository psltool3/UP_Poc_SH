<?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Logger.php');

if(!SessionCheck()){
	return;
}

require('Header.php');

$uid = $_POST["uid"];
$user_id = "";
$user_message = "";
$log_name = "";

$stmt1 = mysqli_prepare($con, "SELECT user_id, message FROM user_message WHERE id = ?");
if ($stmt1) {
	mysqli_stmt_bind_param($stmt1, "s", $uid);
	mysqli_stmt_execute($stmt1);
	$log_result = mysqli_stmt_get_result($stmt1);
	if ($log_result && ($row = $log_result->fetch_assoc())) {
		$user_id = $row['user_id'];
		$user_message = $row['message'];
	}
	mysqli_stmt_close($stmt1);
}

$stmt2 = mysqli_prepare($con, "SELECT username FROM login WHERE uid = ?");
if ($stmt2) {
	mysqli_stmt_bind_param($stmt2, "s", $user_id);
	mysqli_stmt_execute($stmt2);
	$log_result = mysqli_stmt_get_result($stmt2);
	if ($log_result && ($row = $log_result->fetch_assoc())) {
		$log_name = $row['username'];
	}
	mysqli_stmt_close($stmt2);
}

$stmt3 = mysqli_prepare($con, "DELETE FROM user_message WHERE id = ?");
if ($stmt3) {
	mysqli_stmt_bind_param($stmt3, "s", $uid);
	mysqli_stmt_execute($stmt3);
	mysqli_stmt_close($stmt3);
}
mysqli_close($con);

$filteredPost = $_POST;
unset($filteredPost['username'], $filteredPost['password']);
writeLog("User ->" ." Delete Message ->". $_SESSION['user'] . "| Requested JSON -> " . $user_message. " | " . $log_name);

echo "<script>window.location.href = '../SendMessage.php';</script>";


?>
<?php require('Fullui.php');  ?>