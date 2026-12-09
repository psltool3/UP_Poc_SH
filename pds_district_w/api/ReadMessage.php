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
$user_id = '';
$user_message = '';
$log_name = '';

$stmtMsg = mysqli_prepare($con, "SELECT user_id, message FROM user_message WHERE id=?");
if ($stmtMsg) {
	mysqli_stmt_bind_param($stmtMsg, "s", $uid);
	mysqli_stmt_execute($stmtMsg);
	$log_result = mysqli_stmt_get_result($stmtMsg);
	if ($log_result && ($row = $log_result->fetch_assoc())) {
		$user_id = $row['user_id'];
		$user_message = $row['message'];
	}
	mysqli_stmt_close($stmtMsg);
}

$stmtLog = mysqli_prepare($con, "SELECT username FROM login WHERE uid=?");
if ($stmtLog) {
	mysqli_stmt_bind_param($stmtLog, "s", $user_id);
	mysqli_stmt_execute($stmtLog);
	$log_result = mysqli_stmt_get_result($stmtLog);
	if ($log_result && ($row = $log_result->fetch_assoc())) {
		$log_name = $row['username'];
	}
	mysqli_stmt_close($stmtLog);
}

$stmtUpd = mysqli_prepare($con, "UPDATE user_message SET acknowledged='yes' WHERE id=?");
if ($stmtUpd) {
	mysqli_stmt_bind_param($stmtUpd, "s", $uid);
	mysqli_stmt_execute($stmtUpd);
	mysqli_stmt_close($stmtUpd);
}
mysqli_close($con);

$filteredPost = $_POST;
unset($filteredPost['username'], $filteredPost['password']);
writeLog("User ->" ." Read Message ->". $_SESSION['district_user'] . "| Requested JSON -> " . $user_message. " | " . $log_name);


echo "<script>window.location.href = '../Message.php';</script>";


?>
<?php require('Fullui.php');  ?>