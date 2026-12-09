<?php
require('../util/Connection.php');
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

$loginUser = $person->getUsername();
$row = null;
$numrows = 0;
$stmtLogin = mysqli_prepare($con, "SELECT * FROM login WHERE username=?");
if ($stmtLogin) {
	mysqli_stmt_bind_param($stmtLogin, "s", $loginUser);
	mysqli_stmt_execute($stmtLogin);
	$result = mysqli_stmt_get_result($stmtLogin);
	if ($result) {
		$numrows = mysqli_num_rows($result);
		$row = mysqli_fetch_assoc($result);
	}
	mysqli_stmt_close($stmtLogin);
}
$dbHashedPassword = $row ? $row['password'] : '';

if(password_verify($person->getPassword(), $dbHashedPassword)){
	$uid = $_POST["uid"];
	
	$log_name = '';
	$stmtLog = mysqli_prepare($con, "SELECT username FROM login WHERE uid=?");
	if ($stmtLog) {
		mysqli_stmt_bind_param($stmtLog, "s", $uid);
		mysqli_stmt_execute($stmtLog);
		$log_result = mysqli_stmt_get_result($stmtLog);
		if ($log_result && ($rowLog = $log_result->fetch_assoc())) {
			$log_name = $rowLog['username'];
		}
		mysqli_stmt_close($stmtLog);
	}

	$stmtUpd = mysqli_prepare($con, "UPDATE login set verified='1' WHERE uid=?");
	if ($stmtUpd) {
		mysqli_stmt_bind_param($stmtUpd, "s", $uid);
		mysqli_stmt_execute($stmtUpd);
		mysqli_stmt_close($stmtUpd);
	}
	mysqli_close($con);


    $filteredPost = $_POST;
	unset($filteredPost['username'], $filteredPost['password']);
	writeLog("User ->" ." Verify User ->". $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost). " | " . $log_name);

	echo "<script>window.location.href = '../Userdata.php';</script>";
} 
else{
    echo "Error : Password or Username is incorrect";
}



?>
<?php require('Fullui.php');  ?>