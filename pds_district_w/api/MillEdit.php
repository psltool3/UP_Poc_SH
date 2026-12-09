<?php

require('../util/Connection.php');
require('../structures/Mill.php');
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
    return trim($name);
}

function isValidCoordinate($value, $coordinateType) {
    if (!is_numeric($value)) {
        return false;
    }
    $coordinate = floatval($value);
    switch ($coordinateType) {
        case 'latitude':
            return ($coordinate > 0 && $coordinate < 45);
        case 'longitude':
            return ($coordinate > 65);
        default:
            return false;
    }
}

function isStringNumber($stringValue) {
    return is_numeric($stringValue);
}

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

if (!is_numeric($_POST["latitude"]) || $_POST["latitude"] <= 0 || $_POST["latitude"] >= 45) {
	echo "Error : Latitude must be greater than 0 and less than 45";
	exit();
}

if (!is_numeric($_POST["longitude"]) || $_POST["longitude"] <= 65) {
	echo "Error : Longitude must be more than 65";
	exit();
}

$errors = [];

if (!is_numeric($_POST["milling_capacity"]) || (float)$_POST["milling_capacity"] < 0) {
    $errors[] = "Error : Milling Process must be numeric and non-negative";
}

// If any error exists, print all and stop
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo $error . "<br>";
    }
    exit();
}

$dbHashedPassword = $row['password'];
if(password_verify($person->getPassword(), $dbHashedPassword)){
    
    $name = trim($_POST["name"]);

    $id = trim($_POST["id"]);
    if (!preg_match('/^[a-zA-Z0-9]+$/', $id)) {
        echo "Error : ID must be alphanumeric and should not contain spaces or special characters";
        exit();
    }

    $district = formatName($_POST["district"]);
    $latitude = $_POST["latitude"];
    $longitude = $_POST["longitude"];
    $milling_capacity = $_POST["milling_capacity"];
    
    $uniqueid = $_POST["uniqueid"];
    $active = $_POST["active"];

    $Mill = new Mill;
    $Mill->setUniqueid($uniqueid);
    $Mill->setDistrict($district);
    $Mill->setLatitude($latitude);
    $Mill->setLongitude($longitude);
    $Mill->setName($name);
    $Mill->setId($id);
    
    $Mill->setMillingCapacity($milling_capacity);
    
    $Mill->setActive($active);

    $checkId = $Mill->getId();
    $stmtCheck = mysqli_prepare($con, "SELECT uniqueid FROM mill WHERE LOWER(id)=LOWER(?)");
    if ($stmtCheck) {
        mysqli_stmt_bind_param($stmtCheck, "s", $checkId);
        mysqli_stmt_execute($stmtCheck);
        $query_result = mysqli_stmt_get_result($stmtCheck);
        if ($query_result && mysqli_num_rows($query_result) != 0) {
            $rowCheck = mysqli_fetch_assoc($query_result);
            $uniqueid_check = $rowCheck["uniqueid"];
            if ($uniqueid != $uniqueid_check) {
                mysqli_stmt_close($stmtCheck);
                echo "Error : in updating data as Mill id already exist ID: " . htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
                echo "</br>";
                exit();
            }
        }
        mysqli_stmt_close($stmtCheck);
    }

    $mDistrict = $Mill->getDistrict();
    $mName = $Mill->getName();
    $mId = $Mill->getId();
    $mLat = $Mill->getLatitude();
    $mLon = $Mill->getLongitude();
    $mCap = $Mill->getMillingCapacity();
    $mActive = $Mill->getActive();
    $mUniqueid = $Mill->getUniqueid();
    $stmtUpdate = mysqli_prepare($con, "UPDATE mill SET district = ?, name = ?, id = ?, latitude = ?, longitude = ?, milling_capacity = ?, active = ? WHERE uniqueid = ?");
    if ($stmtUpdate) {
        mysqli_stmt_bind_param($stmtUpdate, "ssssssss", $mDistrict, $mName, $mId, $mLat, $mLon, $mCap, $mActive, $mUniqueid);
        mysqli_stmt_execute($stmtUpdate);
        mysqli_stmt_close($stmtUpdate);
    }

    mysqli_close($con);
	
	$filteredPost = $_POST;
	unset($filteredPost['username'], $filteredPost['password']);
	writeLog("User ->" ." Mill Edit ->". $_SESSION['district_user'] . "| Requested JSON -> " . json_encode($filteredPost));

    echo "<script>window.location.href = '../Mill.php';</script>";
} 
else{
    echo "Error : Password or Username is incorrect";
}

?>
<?php require('Fullui.php');  ?>
