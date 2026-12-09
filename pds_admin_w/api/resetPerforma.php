<?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../util/Logger.php');

if(!SessionCheck()){
	return;
}

$user_id = ''; $log_name = '';
$stmtLog1 = mysqli_prepare($con, "SELECT id FROM optimised_table WHERE id=?");
if ($stmtLog1) {
	mysqli_stmt_bind_param($stmtLog1, "s", $uid);
	mysqli_stmt_execute($stmtLog1);
	$log_result = mysqli_stmt_get_result($stmtLog1);
	if ($log_result && ($row = $log_result->fetch_assoc())) { $user_id = $row['id']; }
	mysqli_stmt_close($stmtLog1);
}
$stmtLog2 = mysqli_prepare($con, "SELECT username FROM login WHERE uid=?");
if ($stmtLog2) {
	mysqli_stmt_bind_param($stmtLog2, "s", $user_id);
	mysqli_stmt_execute($stmtLog2);
	$log_result = mysqli_stmt_get_result($stmtLog2);
	if ($log_result && ($row = $log_result->fetch_assoc())) { $log_name = $row['username']; }
	mysqli_stmt_close($stmtLog2);
}

writeLog(json_encode($_POST));

$id = $_POST["id"];

// Update the optimised table where id equals the extracted ID
// prepared below
$filteredPost = $_POST;
unset($filteredPost['username'], $filteredPost['password']);
writeLog("User ->" ." Cost for leg2 Reset ->". $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost). " | " . $log_name);

$stmtUpd = mysqli_prepare($con, "UPDATE optimised_table SET cost = '' WHERE id = ?");
$ok = false;
if ($stmtUpd) {
	mysqli_stmt_bind_param($stmtUpd, "s", $id);
	$ok = mysqli_stmt_execute($stmtUpd);
	mysqli_stmt_close($stmtUpd);
}
if ($ok) {
	
} else {
	echo "Error : updating record: " . $con->error;
	return;
}	

?>
