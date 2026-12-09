<?php

require('../util/Connection.php');
require('../structures/Warehouse.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Logger.php');

require('../util/Security.php');
require('../util/Encryption.php');
$nonceValue = 'nonce_value';

if (!SessionCheck()) {
    die("Unauthorized access. Admin login required.");
    return;
}

require('Header.php');


function formatName($name)
{
    $name = preg_replace('/[^a-zA-Z0-9_ ]/', '', $name);
    $name = ucwords(strtolower($name));
    return trim($name);
}

function isValidCoordinate($value, $coordinateType)
{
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

function isStringNumber($stringValue)
{
    return is_numeric($stringValue);
}

$person = new Login;
$person->setUsername($_POST["username"]);
$Encryption = new Encryption();
$person->setPassword($Encryption->decrypt($_POST["password"], $nonceValue));

if ($_SESSION['user'] != $person->getUsername()) {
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

if (!isValidCoordinate($_POST["latitude"], 'latitude') or !isValidCoordinate($_POST["longitude"], 'longitude')) {
    echo "Error : Check Latitude and Longitude Value";
    exit();
}

if(!isStringNumber($_POST["Warehouse_Capacity_Available"])){
    echo "Error : Warehouse Capacity must be numeric";
    exit();
}

$errors = [];

$dbHashedPassword = $row['password'];
if (password_verify($person->getPassword(), $dbHashedPassword)) {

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

    $agency_name = trim($_POST["agency_name"]);
    if (!preg_match('/^[a-zA-Z0-9_\-\s\/,\.\\&\(\)]+$/', $agency_name)) {
        echo "Error : Agency Name should only contain characters a-z, A-Z, 0-9, underscores, hyphens, spaces, forward slashes, commas, periods, backslashes, ampersands, and brackets";
        exit();
    }
    $agency_name = ucwords(strtolower($agency_name));

    $district = formatName($_POST["district"]);
    $latitude = $_POST["latitude"];
    $longitude = $_POST["longitude"];
    $warehousetype = $_POST["warehousetype"];
    $Warehouse_Capacity_Available = $_POST["Warehouse_Capacity_Available"];
    $uniqueid = uniqid("WH_", );


    $Warehouse = new Warehouse;
    $Warehouse->setUniqueid(substr($uniqueid, 0, 15));
    $Warehouse->setDistrict($district);
    $Warehouse->setLatitude($latitude);
    $Warehouse->setLongitude($longitude);
    $Warehouse->setName($name);
    $Warehouse->setId($id);
    $Warehouse->setWarehousetype($warehousetype);
    $Warehouse->setAgencyName($agency_name);
    $Warehouse->setWarehouseCapacityAvailable($Warehouse_Capacity_Available);
    $Warehouse->setActive("1");

    $numrows_insert = 0;
    $checkId = $Warehouse->getId();
    $stmtCheck = mysqli_prepare($con, "SELECT 1 FROM warehouse WHERE LOWER(id)=LOWER(?)");
    if ($stmtCheck) {
        mysqli_stmt_bind_param($stmtCheck, "s", $checkId);
        mysqli_stmt_execute($stmtCheck);
        $query_insert_result = mysqli_stmt_get_result($stmtCheck);
        if ($query_insert_result) {
            $numrows_insert = mysqli_num_rows($query_insert_result);
        }
        mysqli_stmt_close($stmtCheck);
    }
    if ($numrows_insert == 0) {
        $wDistrict = $Warehouse->getDistrict();
        $wName = $Warehouse->getName();
        $wId = $Warehouse->getId();
        $wAgencyName = $Warehouse->getAgencyName();
        $wType = $Warehouse->getWarehousetype();
        $wLat = $Warehouse->getLatitude();
        $wLon = $Warehouse->getLongitude();
        $wCap = $Warehouse->getWarehouseCapacityAvailable();
        $wUniqueid = $Warehouse->getUniqueid();
        $wActive = $Warehouse->getActive();
        $stmtInsert = mysqli_prepare($con, "INSERT INTO warehouse (district, name, id, agency_name, warehousetype, latitude, longitude, Warehouse_Capacity_Available, uniqueid, active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmtInsert) {
            mysqli_stmt_bind_param($stmtInsert, "ssssssssss", $wDistrict, $wName, $wId, $wAgencyName, $wType, $wLat, $wLon, $wCap, $wUniqueid, $wActive);
            mysqli_stmt_execute($stmtInsert);
            mysqli_stmt_close($stmtInsert);
        }
        mysqli_close($con);
        $filteredPost = $_POST;
        unset($filteredPost['username'], $filteredPost['password']);
        writeLog("User ->" . " Warehouse added ->" . $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost));
        echo "<script>window.location.href = '../Warehouse.php';</script>";
    } else {
        echo "Error : in Insertion as Warehouse id already exist";
    }
} else {
    echo "Error : Password or Username is incorrect";
}


?>
<?php require('Fullui.php'); ?>