<?php

require('../util/Connection.php');
require('../util/Security.php');
require('../structures/Login.php');
require ('../util/Encryption.php');
require ('../util/SessionFunction.php');
session_start();
$nonceValue = 'nonce_value';

if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Something went wrong. Request denied.");
}

$sessionCaptcha = $_SESSION['captcha'] ?? '';
unset($_SESSION['captcha']);

if (empty($_POST['captchainput']) || empty($sessionCaptcha) || $sessionCaptcha !== $_POST['captchainput']) {
	die("Please Check Captcha");
}

checkLoginRateLimit($con);
$person = new Login;
$person->setUsername($_POST["username"]);
$Encryption = new Encryption();
$person->setPassword($Encryption->decrypt($_POST["password"], $nonceValue));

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

if(empty($row)){
    recordLoginAttempt($con);
	die("Error : Password or Username is incorrect");
}

$dbHashedPassword = $row['password'];
if(password_verify($person->getPassword(), $dbHashedPassword)){
 if($row['role']=="admin"){
		$count = 1 + $row['count'];
		$uniqueId = uniqid();
		$authToken = md5($uniqueId);
		$currentLoginTime = date("Y-m-d H:i:s");
		$loginUserUpd = $person->getUsername();
$stmtUpd = mysqli_prepare($con, "UPDATE login SET token=?, lastlogin=?, count=? WHERE username=?");
if ($stmtUpd) {
    mysqli_stmt_bind_param($stmtUpd, "ssis", $authToken, $currentLoginTime, $count, $loginUserUpd);
    mysqli_stmt_execute($stmtUpd);
    mysqli_stmt_close($stmtUpd);
}
		
		$_SESSION['user'] = $person->getUsername();
		$_SESSION['token'] = $authToken;
		
		mysqli_close($con);
		echo "<script>window.location.href = '../Home.php';</script>";
    }
		else{
		echo "DFPD are not allowed to log in here.";
		exit();
	}
} 
else{
    recordLoginAttempt($con);
    echo "Error : Password or Username is incorrect";
}

?>
