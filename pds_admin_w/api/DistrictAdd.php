<?php

require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Security.php');
require('../util/Logger.php');
require ('../util/Encryption.php');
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
// $person->setPassword($_POST["password"]);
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
	$dId = uniqid();
	$dName = formatName($_POST['name']);
	$District = new District;
	$District->setId($dId);
	$District->setName($dName);

	$numrows = 0;
	$stmtCheck = mysqli_prepare($con, "SELECT 1 FROM Districts WHERE name=?");
	if ($stmtCheck) {
		mysqli_stmt_bind_param($stmtCheck, "s", $dName);
		mysqli_stmt_execute($stmtCheck);
		$result = mysqli_stmt_get_result($stmtCheck);
		if ($result) {
			$numrows = mysqli_num_rows($result);
		}
		mysqli_stmt_close($stmtCheck);
	}
	if($numrows>0){
		echo "Error : District name already exist";
		exit();
	}
	$stmtInsert = mysqli_prepare($con, "INSERT INTO Districts(id, name) VALUES (?, ?)");
	if ($stmtInsert) {
		mysqli_stmt_bind_param($stmtInsert, "ss", $dId, $dName);
		mysqli_stmt_execute($stmtInsert);
		mysqli_stmt_close($stmtInsert);
	}
	mysqli_close($con);

	$filteredPost = $_POST;
	unset($filteredPost['username'], $filteredPost['password']);
	writeLog("User ->" ." District added ->". $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost));

	echo "<script>window.location.href = '../District.php';</script>";
}else{
	echo "Password or Username is incorrect" ;
}
?>
<?php require('Fullui.php');  ?>