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


function formatName($name) {
	if(preg_match('/[^a-zA-Z\s]/', $name)){
        echo "Error : Name contains invalid characters. Only letters and spaces are allowed.";
		exit();
    }
    $name = ucwords(strtolower($name));
    return trim($name);
}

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
$numrows = 0;
if ($stmtLogin) {
	mysqli_stmt_bind_param($stmtLogin, "s", $usernameParam);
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
    $dName = formatName(str_replace("'","",$_POST['name']));
    $dId = str_replace("'","",$_POST['uid']);
    $District = new District;
	$District->setName($dName);
	$District->setId($dId);

	$result = false;
	$stmtUpdate = mysqli_prepare($con, "UPDATE Districts SET name=? WHERE id = ?");
	if ($stmtUpdate) {
		mysqli_stmt_bind_param($stmtUpdate, "ss", $dName, $dId);
		$result = mysqli_stmt_execute($stmtUpdate);
		mysqli_stmt_close($stmtUpdate);
	}

	mysqli_close($con);

	if($result){
		//header("Location:../District.php");
		$filteredPost = $_POST;
		unset($filteredPost['username'], $filteredPost['password']);
		writeLog("User ->" ." District Name Edit->". $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost));
		echo "<script>window.location.href = '../District.php';</script>";
	}
	else{
	echo "Error : in update";
	}
}else{
	echo "Error : Password or Username is incorrect";
}

?>
<?php require('Fullui.php');  ?>