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
	$name = preg_replace('/[^a-zA-Z0-9_ ]/', '', $name);
    $name = ucwords(strtolower($name));
    return trim($name);
}

function isValidCoordinate($value, $coordinateType) {
    // Check if the value is a number and not a string
    if (!is_numeric($value)) {
        return false;
    }
	
    // Convert the value to a float
    $coordinate = floatval($value);

    // Check if it's latitude or longitude and validate within the range
    switch ($coordinateType) {
        case 'latitude':
            return ($coordinate >= -90 && $coordinate <= 90);
        case 'longitude':
            return ($coordinate >= -180 && $coordinate <= 180);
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


if(!isValidCoordinate($_POST["latitude"],'latitude') or !isValidCoordinate($_POST["longitude"],'longitude')){
	echo "Error : Check Latitude and Longitude Value";
	exit();
}

if (
    !isValidCoordinate($_POST["latitude"], 'latitude') ||
    !isValidCoordinate($_POST["longitude"], 'longitude') ||
    $_POST["latitude"] >= 40 ||
    $_POST["longitude"] <= 65
) {
    echo "Error : Latitude must be less than 40 and Longitude must be greater than 65";
    exit();
}

$errors = [];



if (!is_numeric($_POST["milling_capacity"])) {
    $errors[] = "Error : Milling Capacity must be numeric";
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
    if (!preg_match('/^[a-zA-Z0-9_\-\s\/,\.\\&\(\)]+$/', $name)) {
        echo "Error : Name should only contain characters a-z, A-Z, 0-9, underscores, hyphens, spaces, forward slashes, commas, periods, backslashes, ampersands, and brackets";
        exit();
    }
    $name = ucwords(strtolower($name));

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
	writeLog("User ->" ." Mill Edit ->". $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost));

    echo "<script>window.location.href = '../Mill.php';</script>";
} 
else{
    echo "Error : Password or Username is incorrect";
}

?>
<?php require('Fullui.php');  ?>
