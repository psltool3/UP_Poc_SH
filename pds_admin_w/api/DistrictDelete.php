<?php

require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Security.php');
require ('../util/Encryption.php');
require('../util/Logger.php');
$nonceValue = 'nonce_value';

if(!SessionCheck()){
	return;
}

require('Header.php');


$person = new Login;
$person->setUsername($_POST["username"]);

$Encryption = new Encryption();
$person->setPassword($Encryption->decrypt($_POST["password"], $nonceValue));


if($_SESSION['user']!=$person->getUsername()){
	echo "User is logged in with different username and password";
	return;
}

$usernameParam = $person->getUsername();
$stmtLogin = mysqli_prepare($con, "SELECT * FROM login WHERE username=?");
$row = null;
if ($stmtLogin) {
	mysqli_stmt_bind_param($stmtLogin, "s", $usernameParam);
	mysqli_stmt_execute($stmtLogin);
	$result = mysqli_stmt_get_result($stmtLogin);
	if ($result) {
		$row = mysqli_fetch_assoc($result);
	}
	mysqli_stmt_close($stmtLogin);
}

$dbHashedPassword = $row ? $row['password'] : '';
if(password_verify($person->getPassword(), $dbHashedPassword)){
	$dId = $_POST['uid'];
	$District = new District;
	$District->setId($dId);
	
	$log_name = "";
	$stmtLog = mysqli_prepare($con, "SELECT name FROM Districts WHERE id=?");
	if ($stmtLog) {
		mysqli_stmt_bind_param($stmtLog, "s", $dId);
		mysqli_stmt_execute($stmtLog);
		$log_result = mysqli_stmt_get_result($stmtLog);
		if ($log_result && ($rowLog = $log_result->fetch_assoc())) {
			$log_name = $rowLog['name'];
		}
		mysqli_stmt_close($stmtLog);
	}

	$stmtDel = mysqli_prepare($con, "DELETE FROM Districts WHERE id=?");
	if ($stmtDel) {
		mysqli_stmt_bind_param($stmtDel, "s", $dId);
		mysqli_stmt_execute($stmtDel);
		mysqli_stmt_close($stmtDel);
	}
	mysqli_close($con);
	
	$filteredPost = $_POST;
	unset($filteredPost['username'], $filteredPost['password']);
	writeLog("User ->" ." District deleted -> ". $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost) . " | " . $log_name);


	echo "<script>window.location.href = '../District.php';</script>";
}else{
	echo "Password or Username is incorrect" ;
}

?>
<?php require('Fullui.php');  ?>