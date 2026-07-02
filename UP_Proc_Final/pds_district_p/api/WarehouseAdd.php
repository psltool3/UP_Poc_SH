<?php

require('../util/Connection.php');
require('../structures/Warehouse.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Logger.php');

require('../util/Security.php');
require ('../util/Encryption.php');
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

if($_SESSION['district_user']!=$person->getUsername()){
	echo "User is logged in with different username and password";
	return;
}

$query = "SELECT * FROM login WHERE username='".$person->getUsername()."'";
$result = mysqli_query($con,$query);
$row = mysqli_fetch_assoc($result);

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

if(!isStringNumber($_POST["raw_rice"])){
	$errors[] = "Error : Raw Rice must be numeric";
}

if(!isStringNumber($_POST["parboiled_rice"])){
	$errors[] = "Error : Parboiled Rice must be numeric";
}

if(!empty($errors)){
	foreach($errors as $error){
		echo $error."<br>";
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
    $type = $_POST["type"];
    $warehousetype = $_POST["warehousetype"];
    
    $raw_rice = $_POST["raw_rice"];
    $parboiled_rice = $_POST["parboiled_rice"];
    $storage_rice = $_POST["storage_rice"];
    $storage_parboiled_rice = $_POST["storage_parboiled_rice"];
    
    $uniqueid = uniqid("WAREHOUSE_",);

    $Warehouse = new Warehouse;
    $Warehouse->setUniqueid(substr($uniqueid,0,15));
    $Warehouse->setDistrict($district);
    $Warehouse->setLatitude($latitude);
    $Warehouse->setLongitude($longitude);
    $Warehouse->setName($name);
    $Warehouse->setId($id);
    $Warehouse->setWarehousetype($warehousetype);
    $Warehouse->setType($type);
    
    $Warehouse->setRawRice($raw_rice);
    $Warehouse->setParboiledRice($parboiled_rice);
    $Warehouse->setStorageRice($storage_rice);
    $Warehouse->setStorageParboiledRice($storage_parboiled_rice);
    
    $Warehouse->setActive("1");

    $query_insert_check = $Warehouse->checkInsert($Warehouse);
    $query_insert_result = mysqli_query($con, $query_insert_check);
    $numrows_insert = mysqli_num_rows($query_insert_result);
    if($numrows_insert==0){
        $query = $Warehouse->insert($Warehouse);
        mysqli_query($con, $query);
        mysqli_close($con);
		$filteredPost = $_POST;
		unset($filteredPost['username'], $filteredPost['password']);
		writeLog("User ->" ." Warehouse added ->". $_SESSION['district_user'] . "| Requested JSON -> " . json_encode($filteredPost));
        echo "<script>window.location.href = '../Warehouse.php';</script>"; // Redirect to WarehouseAdd or Warehouse list
    }
    else{
        echo "Error : in Insertion as Warehouse id already exist";
    }
} 
else{
    echo "Error : Password or Username is incorrect";
}

?>
<?php require('Fullui.php');  ?>