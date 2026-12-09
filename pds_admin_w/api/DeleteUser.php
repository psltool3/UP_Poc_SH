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

// Query the database to get the stored hash for the username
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

    // Use password_verify to check if the entered password matches the hashed password in the database
    if ($row && password_verify($person->getPassword(), $row['password'])) {
        // Password is correct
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

        $stmtDel = mysqli_prepare($con, "DELETE FROM login WHERE uid=?");
        if ($stmtDel) {
            mysqli_stmt_bind_param($stmtDel, "s", $uid);
            mysqli_stmt_execute($stmtDel);
            mysqli_stmt_close($stmtDel);
        }
        mysqli_close($con);
		
		$filteredPost = $_POST;
		unset($filteredPost['username'], $filteredPost['password']);
		writeLog("User ->" ." Delete User ->". $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost). " | " . $log_name);

        echo "<script>window.location.href = '../Userdata.php';</script>";
    } else {
        // Password is incorrect
        echo "Error : Username or Password is incorrect";
        return;
    }

?>
<?php require('Fullui.php');  ?>