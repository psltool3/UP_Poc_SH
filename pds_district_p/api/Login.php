<?php
require('../util/Connection.php');
require('../structures/Login.php');
require('../util/Encryption.php');
require('../util/Security.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Something went wrong. Request denied.");
}

$sessionCaptcha = $_SESSION['captcha'] ?? '';
unset($_SESSION['captcha']);

if (empty($_POST['captchainput']) || empty($sessionCaptcha) || $sessionCaptcha !== $_POST['captchainput']) {
	die("Please Check Captcha");
}

$person = new Login;
$person->setUsername($_POST["username"]);
$nonceValue = 'nonce_value';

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
	die("Error : Password or Username is incorrect");
}

if ($row['role'] == 'admin') {
		echo "Error: Admins are not allowed to log in here.";
		exit;
}

if ($row['role'] == 'dfpd') {
		echo "Error: DFPD are not allowed to log in here.";
		exit;
}

if ($row["verified"] == 0) {
		echo "Error: Your account needs to be verified. Please contact admin.";
		exit;
}

$dbHashedPassword = $row['password'];
if(password_verify($person->getPassword(), $dbHashedPassword)){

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

	$_SESSION['district_user'] = $person->getUsername();
	$_SESSION['district_password'] = $person->getPassword();
	$_SESSION['district_district'] = $row["role"];
	$_SESSION['district_token'] = $authToken;

	// Close the database connection
	mysqli_close($con);
	echo "<script>window.location.href = '../Home.php';</script>";
} 
else{
    echo "Error : Password or Username is incorrect";
}

?>
<?php require('Fullui.php');  ?>