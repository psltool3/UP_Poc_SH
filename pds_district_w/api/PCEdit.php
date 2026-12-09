<?php

require('../util/Connection.php');
require('../structures/PC.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
$paddy_is_zero = (isset($_POST['paddy']) && (trim((string)$_POST['paddy']) === '0' || $_POST['paddy'] === 0));
require('../util/Security.php');
if ($paddy_is_zero) {
    $_POST['paddy'] = '0';
}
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

if (!isStringNumber($_POST["paddy"]) || $_POST["paddy"] < 0) {
	echo "Error : Check Paddy Value (Paddy procurement must not be negative)";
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

    $agency_name = trim($_POST["agency_name"]);
    if (!preg_match('/^[a-zA-Z0-9_\-\s\/,\.\\&\(\)]+$/', $agency_name)) {
        echo "Error : Agency Name should only contain characters a-z, A-Z, 0-9, underscores, hyphens, spaces, forward slashes, commas, periods, backslashes, ampersands, and brackets";
        exit();
    }
    $agency_name = ucwords(strtolower($agency_name));

    $district = formatName($_POST["district"]);
    $latitude = $_POST["latitude"];
    $longitude = $_POST["longitude"];
    $paddy = $_POST["paddy"];
    $uniqueid = $_POST["uniqueid"];
    $active = $_POST["active"];

    $PC = new PC;
    $PC->setUniqueid($uniqueid);
    $PC->setDistrict($district);
    $PC->setLatitude($latitude);
    $PC->setLongitude($longitude);
    $PC->setName($name);
    $PC->setId($id);
    $PC->setAgencyName($agency_name);
    $PC->setPaddy($paddy);
    $PC->setActive($active);

    $checkId = $PC->getId();
    $stmtCheck = mysqli_prepare($con, "SELECT uniqueid FROM pc1 WHERE LOWER(PC_ID)=LOWER(?)");
    if ($stmtCheck) {
        mysqli_stmt_bind_param($stmtCheck, "s", $checkId);
        mysqli_stmt_execute($stmtCheck);
        $query_result = mysqli_stmt_get_result($stmtCheck);
        if ($query_result && mysqli_num_rows($query_result) != 0) {
            $rowCheck = mysqli_fetch_assoc($query_result);
            $uniqueid_check = $rowCheck["uniqueid"];
            if ($uniqueid != $uniqueid_check) {
                mysqli_stmt_close($stmtCheck);
                echo "Error : in updating data as PC id already exist ID: " . htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
                echo "</br>";
                exit();
            }
        }
        mysqli_stmt_close($stmtCheck);
    }

    $pDistrict = $PC->getDistrict();
    $pName = $PC->getName();
    $pId = $PC->getId();
    $pAgencyName = $PC->getAgencyName();
    $pLat = $PC->getLatitude();
    $pLon = $PC->getLongitude();
    $pPaddy = $PC->getPaddy();
    $pActive = $PC->getActive();
    $pUniqueid = $PC->getUniqueid();
    $stmtUpdate = mysqli_prepare($con, "UPDATE pc1 SET PC_District = ?, PC_Name = ?, PC_ID = ?, Agency_Name = ?, PC_Lat = ?, PC_Long = ?, PC_Paddy = ?, active = ? WHERE uniqueid = ?");
    if ($stmtUpdate) {
        mysqli_stmt_bind_param($stmtUpdate, "sssssssss", $pDistrict, $pName, $pId, $pAgencyName, $pLat, $pLon, $pPaddy, $pActive, $pUniqueid);
        mysqli_stmt_execute($stmtUpdate);
        mysqli_stmt_close($stmtUpdate);
    }

    mysqli_close($con);
	
	$filteredPost = $_POST;
	unset($filteredPost['username'], $filteredPost['password']);
	writeLog("User ->" ." PC Edit ->". $_SESSION['district_user'] . "| Requested JSON -> " . json_encode($filteredPost));

    echo "<script>window.location.href = '../PC.php';</script>";
} 
else{
    echo "Error : Password or Username is incorrect";
}

?>
<?php require('Fullui.php');  ?>
