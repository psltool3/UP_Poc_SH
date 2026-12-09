<?php

require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Logger.php');
require('../util/Security.php');
require ('../util/Encryption.php');
$nonceValue = 'nonce_value';

function generateRandomId($length = 10) {
    // Generate random bytes
    $bytes = random_bytes(ceil($length / 2));
    
    // Convert random bytes to hexadecimal string
    $randomId = substr(bin2hex($bytes), 0, $length);

    return $randomId;
}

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
$message = $_POST['message'];
$uniqueid = $_POST['uniqueid'];

if (preg_match('/[<>\'\"&%;()]/', $message) || preg_match('/[<>\'\"&%;()]/', $uniqueid)) {
    echo "Error : Special characters are not allowed.";
    return;
}

if (strlen($message) > 300) {
    echo "Error : Message cannot exceed 300 characters.";
    return;
}
$date = date('Y-m-d H:i:s');

if($uniqueid=="all"){
	$query = "SELECT uid FROM login WHERE role!='admin'";
	$result = mysqli_query($con,$query);
	$stmtIns = mysqli_prepare($con, "INSERT INTO user_message (id,user_id,message,date,acknowledged) VALUES (?, ?, ?, ?, 'no')");
	while($row = mysqli_fetch_assoc($result)){
		$uniqueid = $row['uid'];
		$id = generateRandomId(10);
		if ($stmtIns) {
			mysqli_stmt_bind_param($stmtIns, "ssss", $id, $uniqueid, $message, $date);
			mysqli_stmt_execute($stmtIns);
		}
	}
	if ($stmtIns) { mysqli_stmt_close($stmtIns); }
}
else{
	$id = generateRandomId(10);
	$stmtIns = mysqli_prepare($con, "INSERT INTO user_message (id,user_id,message,date,acknowledged) VALUES (?, ?, ?, ?, 'no')");
	if ($stmtIns) {
		mysqli_stmt_bind_param($stmtIns, "ssss", $id, $uniqueid, $message, $date);
		mysqli_stmt_execute($stmtIns);
		mysqli_stmt_close($stmtIns);
	}
}

$log_name = '';
$stmtLog = mysqli_prepare($con, "SELECT username FROM login WHERE uid=?");
if ($stmtLog) {
	mysqli_stmt_bind_param($stmtLog, "s", $uniqueid);
	mysqli_stmt_execute($stmtLog);
	$log_result = mysqli_stmt_get_result($stmtLog);
	if ($log_result && ($rowLog = $log_result->fetch_assoc())) {
		$log_name = $rowLog['username'];
	}
	mysqli_stmt_close($stmtLog);
}

$filteredPost = $_POST;
unset($filteredPost['username'], $filteredPost['password']);
writeLog("User ->" ." Send  Message ->". $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost). " | " . $log_name);

echo "<script>window.location.href = '../SendMessage.php';</script>";

} 
else{
    echo "Error : Password or Username is incorrect";
}
?>
<?php require('Fullui.php');  ?>