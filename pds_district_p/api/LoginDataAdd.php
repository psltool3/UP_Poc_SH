<?php
require('../util/Connection.php');
require('../structures/Login.php');
require('../util/SessionFunction.php');

if(!SessionCheck()){
	return;
}



$person = new Login;
$person->setUsername($_POST["username"]);
$person->setPassword($_POST["password"]);

if($_SESSION['district_user']!=$person->getUsername()){
	echo "User is logged in with different username and password";
	return;
}

$loginUser = $person->getUsername();
$loginPass = $person->getPassword();
$numrows = 0;
$stmtLogin = mysqli_prepare($con, "SELECT 1 FROM login WHERE username=? AND password=?");
if ($stmtLogin) {
	mysqli_stmt_bind_param($stmtLogin, "ss", $loginUser, $loginPass);
	mysqli_stmt_execute($stmtLogin);
	$result = mysqli_stmt_get_result($stmtLogin);
	if ($result) {
		$numrows = mysqli_num_rows($result);
	}
	mysqli_stmt_close($stmtLogin);
}

if($numrows == 0){
	echo "Error : Password or Username is incorrect";
	return;
}


$person = new Login;
$person->setUsername($_POST["newusername"]);
$person->setPassword($_POST["newpassword"]);
$person->setRole($_POST["district"]);
$uid = uniqid();

$newU = $person->getUsername();
$numrows = 0;
$stmtChk = mysqli_prepare($con, "SELECT 1 FROM login WHERE username=?");
if ($stmtChk) {
	mysqli_stmt_bind_param($stmtChk, "s", $newU);
	mysqli_stmt_execute($stmtChk);
	$result = mysqli_stmt_get_result($stmtChk);
	if ($result) {
		$numrows = mysqli_num_rows($result);
	}
	mysqli_stmt_close($stmtChk);
}

if($numrows == 1){
	echo "Error : Username already exist";
}
else if($numrows == 0){
	$newPass = $person->getPassword();
	$newRole = strtolower($person->getRole());
	$stmtIns = mysqli_prepare($con, "INSERT INTO login (username,password,uid,role,verified,token,lastlogin) VALUES (?, ?, ?, ?, '0', '', '')");
	if ($stmtIns) {
		mysqli_stmt_bind_param($stmtIns, "ssss", $newU, $newPass, $uid, $newRole);
		mysqli_stmt_execute($stmtIns);
		mysqli_stmt_close($stmtIns);
	}

	mysqli_close($con);
	echo "<script>window.location.href = '../Userdata.php';</script>";
}
?>
<?php require('Fullui.php');  ?>