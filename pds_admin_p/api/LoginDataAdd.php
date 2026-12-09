<?php
require('../util/Connection.php');
require('../structures/Login.php');
require('../util/SessionFunction.php');
require ('../util/Encryption.php');
require('../util/Logger.php');

if(!SessionCheck()){
    return;
}

require('Header.php');
$nonceValue = 'nonce_value';

if (!isset($_POST["username"], $_POST["password"], $_POST["newusername"], $_POST["newpassword"], $_POST["district"])) {
    echo "Error : Missing required fields";
    return;
}

// Get the username and password from the POST data
$person = new Login;
$person->setUsername($_POST["username"]);
$person->setPassword($_POST["password"]);

// Check if the session user matches the submitted username
if($_SESSION['user']!=$person->getUsername()){
    echo "User is logged in with a different username and password";
    return;
}

// Validate password length
if (strlen($_POST["newusername"]) < '4') {
    echo "Username must be at least 4 characters long";
    return;
}

$Encryption = new Encryption();
$person->setPassword($Encryption->decrypt($_POST["password"], $nonceValue));

$decryptedNewPassword = $Encryption->decrypt($_POST["newpassword"], $nonceValue);
if (!preg_match('/^.{5,}$/', $decryptedNewPassword)) {
    echo "Error : Password must contain at least 5 characters.";
    return;
}

$newusername = htmlspecialchars($_POST["newusername"], ENT_QUOTES, 'UTF-8');

// Ensure the new username doesn't contain special characters (optional)
if (!preg_match('/^[a-zA-Z0-9_@]+$/', $newusername)) {
    echo "Username can only contain letters, numbers, underscores and @.";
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

// Check if the username exists and verify the password using password_verify

    if (password_verify($person->getPassword(), $row['password'])) {
        $person = new Login;
        $person->setUsername($_POST["newusername"]);
        $person->setPassword($decryptedNewPassword);
        $person->setRole($_POST["district"]);
        $uid = uniqid();
		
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

        // Hash the new password before inserting it into the database
        $hashedPassword = password_hash($person->getPassword(), PASSWORD_DEFAULT);

        // Check if the new username already exists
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
            echo "Error : Username already exists";
        } else {
            // Insert the new user with the hashed password
            $newRole = strtolower($person->getRole());
            $stmtIns = mysqli_prepare($con, "INSERT INTO login (username, password, uid, role, verified) VALUES (?, ?, ?, ?, '1')");
            if ($stmtIns) {
                mysqli_stmt_bind_param($stmtIns, "ssss", $newU, $hashedPassword, $uid, $newRole);
                mysqli_stmt_execute($stmtIns);
                mysqli_stmt_close($stmtIns);
            }
            mysqli_close($con);
			$filteredPost = $_POST;
			unset($filteredPost['username'], $filteredPost['password']);
			writeLog("User ->" ." User Add ->". $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost). " | " . $person->getUsername());
            echo "<script>window.location.href = '../Userdata.php';</script>";
        }

    } else {
        
        echo "Error : Username or Password is incorrect";
        return;
    }

?>
<?php require('Fullui.php'); ?>
