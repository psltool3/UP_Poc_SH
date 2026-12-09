<?php

require('../util/Connection.php');
require('../structures/Warehouse.php');
require('../util/SessionFunction.php');
require('../util/Security.php');
require ('../util/Encryption.php');
require('../util/Logger.php');
$nonceValue = 'nonce_value';

require('../structures/Login.php');

if(!SessionCheck()){
	return;
}

$district = $_SESSION["district_district"];

require('Header.php');

$person = new Login;
$person->setUsername($_POST["username"]);
$Encryption = new Encryption();
$person->setPassword($Encryption->decrypt($_POST["password"], $nonceValue));

if($_SESSION['district_user']!=$person->getUsername()){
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
	$uid = $_POST['uid'];
	$Warehouse = new Warehouse;
	$Warehouse->setUniqueid($uid);

	$log_name = "all";
	$stmtLog = mysqli_prepare($con, "SELECT name FROM warehouse WHERE uniqueid=?");
	if ($stmtLog) {
		mysqli_stmt_bind_param($stmtLog, "s", $uid);
		mysqli_stmt_execute($stmtLog);
		$log_result = mysqli_stmt_get_result($stmtLog);
		if ($log_result && ($rowLog = $log_result->fetch_assoc())) {
			$log_name = $rowLog['name'];
		}
		mysqli_stmt_close($stmtLog);
	}
	
	$filteredPost = $_POST;
	unset($filteredPost['username'], $filteredPost['password']);
	writeLog("district_user ->" ." Warehouse deleted -> ". $_SESSION['district_user'] . "| Requested JSON -> " . json_encode($filteredPost) . " | " . $log_name);

	if ($uid == "all") {
		$stmtDel = mysqli_prepare($con, "DELETE FROM warehouse WHERE LOWER(district)=LOWER(?)");
		if ($stmtDel) {
			mysqli_stmt_bind_param($stmtDel, "s", $district);
			mysqli_stmt_execute($stmtDel);
			mysqli_stmt_close($stmtDel);
		}
	} else {
		$stmtDel = mysqli_prepare($con, "DELETE FROM warehouse WHERE uniqueid=?");
		if ($stmtDel) {
			mysqli_stmt_bind_param($stmtDel, "s", $uid);
			mysqli_stmt_execute($stmtDel);
			mysqli_stmt_close($stmtDel);
		}
	}
	mysqli_close($con);
	echo "<script>window.location.href = '../Warehouse.php';</script>";
} 
else{
    echo "Error : Password or Username is incorrect";
}



?>
<?php require('Fullui.php');  ?>