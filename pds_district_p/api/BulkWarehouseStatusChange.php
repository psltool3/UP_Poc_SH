<?php

require('../util/Connection.php');
require('../structures/Warehouse.php');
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

if($_SESSION['district_user']!=$person->getUsername()){
	echo "User is logged in with different username and password";
	return;
}

$loginUser = $person->getUsername();
$row = null;
$stmtLogin = mysqli_prepare($con, "SELECT * FROM login WHERE username=?");
if ($stmtLogin) {
	mysqli_stmt_bind_param($stmtLogin, "s", $loginUser);
	mysqli_stmt_execute($stmtLogin);
	$result = mysqli_stmt_get_result($stmtLogin);
	if ($result) {
		$row = mysqli_fetch_assoc($result);
	}
	mysqli_stmt_close($stmtLogin);
}

$dbHashedPassword = $row['password'];
if(password_verify($person->getPassword(), $dbHashedPassword)){
	$district = $_POST["district"];
	$status = $_POST["status"];

	if($status=='active'){
		$newActive = '1';
		writeLog("User ->" ." Warehouse Active -> ". $_SESSION['district_user'] . "| " . $district);
	}
	else{
		$newActive = '0';
		writeLog("User ->" ." Warehouse InActive -> ". $_SESSION['district_user'] . "| " . $district);
	}
	$stmtUpd = mysqli_prepare($con, "UPDATE warehouse SET active=? WHERE district=?");
	if ($stmtUpd) {
		mysqli_stmt_bind_param($stmtUpd, "ss", $newActive, $district);
		mysqli_stmt_execute($stmtUpd);
		mysqli_stmt_close($stmtUpd);
	}
	echo "<script>window.location.href = '../Warehouse.php';</script>";
} 
else{
    echo "Error : Password or Username is incorrect";
}


?>
<?php require('Fullui.php');  ?>
