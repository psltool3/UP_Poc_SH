<?php
require('../util/Connection.php');
require('../structures/Warehouse.php');
require('../util/SessionFunction.php');
if (!SessionCheck()) { http_response_code(403); exit('Unauthorized access.'); }
require('../structures/Login.php');
ini_set('max_execution_time', 3000);
require('../util/Logger.php');
require('../util/Security.php');
require ('../util/Encryption.php');
$nonceValue = 'nonce_value';

require('Header.php');

$mapData = [
    "District" => "district",
    "Name of Warehouse" => "name",
    "Warehouse ID" => "id",
    "Motorable/Non-Motorable" => "type",
    "Warehouse Type" => "warehousetype",
    "Latitude" => "latitude",
    "Longitude" => "longitude",
    "Raw Rice" => "raw_rice",
    "Parboiled Rice" => "parboiled_rice",
    "Storage Raw Rice" => "storage_rice",
    "Storage Parboiled Rice" => "storage_parboiled_rice",
	"Active/Not-Active" => "active"
];

// Reverse mapping
$reverseMapData = array_flip($mapData);

$person = new Login;
$person->setUsername($_POST["username"]);
$Encryption = new Encryption();
$person->setPassword($Encryption->decrypt($_POST["password"], $nonceValue));

if($_SESSION['district_user']!=$person->getUsername()){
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
$districts = [];
$query = "SELECT name FROM districts WHERE 1";
$result = mysqli_query($con,$query);
$numrows = mysqli_num_rows($result);
if($numrows>0){
	while($row=mysqli_fetch_assoc($result)){
		if(strtolower($row["name"])==strtolower($_SESSION["district_district"])){
			array_push($districts,$row["name"]);
		}
	}
}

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


// Filter the excel data 
function filterData(&$str){ 
    $str = str_replace("\t", "", $str);
}

$redirect = 1;

try{
	//if (isset($_POST["submit"])){
		$fileName = $_FILES["file"]["tmp_name"];
		if ($_FILES["file"]["size"] > 0) {
			$file = fopen($fileName, "r");
			$i = 0;
			$district = -1;
			$name = -1;
			$id = -1;
			$warehousetype = -1;
			$type = -1;
			$latitude = -1;
			$longitude = -1;
			$raw_rice = -1;
            $parboiled_rice = -1;
            $storage_rice = -1;
            $storage_parboiled_rice = -1;
			$active = -1;
			while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
				if($i>0){
					if($district<0 or $name<0 or $id<0 or $type<0 or $raw_rice<0 or $parboiled_rice<0 or $latitude<0 or $longitude<0 or $warehousetype<0 or $active<0){
						echo "Error : You have modified Template Header, please check";
						exit();
					}
					if(!isValidCoordinate($column[$latitude],'latitude') or !isValidCoordinate($column[$longitude],'longitude')){
						echo "Error : Check Latitude and Longitude Value Latitude: ".$column[$latitude]." Longitude: ".$column[$longitude];
						echo "</br>";
						$redirect = 0;
					}
					if(!isStringNumber($column[$raw_rice])){
						echo "Error : Check Raw Rice Value: ".$column[$raw_rice];
						echo "</br>";
						$redirect = 0;
					}
                    if(!isStringNumber($column[$parboiled_rice])){
						echo "Error : Check Parboiled Rice Value: ".$column[$parboiled_rice];
						echo "</br>";
						$redirect = 0;
					}
                    
                    if($storage_rice >= 0 && isset($column[$storage_rice]) && $column[$storage_rice] != "" && !isStringNumber($column[$storage_rice])){
						echo "Error : Check Storage Raw Rice Value: ".$column[$storage_rice];
						echo "</br>";
						$redirect = 0;
					}
                    
                    if($storage_parboiled_rice >= 0 && isset($column[$storage_parboiled_rice]) && $column[$storage_parboiled_rice] != "" && !isStringNumber($column[$storage_parboiled_rice])){
						echo "Error : Check Storage Parboiled Rice Value: ".$column[$storage_parboiled_rice];
						echo "</br>";
						$redirect = 0;
					}
 
					if(!in_array($column[$district], $districts)){
						echo "Error : Check District Name: ".$column[$district];
						echo "</br>";
						$redirect = 0;
					}
					
					// Raw Rice should not exceed Storage Raw Rice
					if($storage_rice >= 0 && isset($column[$storage_rice]) && $column[$storage_rice] != ""){
						$raw = floatval($column[$raw_rice]);
						$storage = floatval($column[$storage_rice]);

						if($raw > $storage){
							echo "Error : Raw Rice cannot be greater than Storage Raw Rice. Raw Rice: ".$raw." Storage Raw Rice: ".$storage;
							echo "</br>";
							$redirect = 0;
						}
					}

					// Parboiled Rice should not exceed Storage Parboiled Rice
					if($storage_parboiled_rice >= 0 && isset($column[$storage_parboiled_rice]) && $column[$storage_parboiled_rice] != ""){
						$parboiled = floatval($column[$parboiled_rice]);
						$storage_pb = floatval($column[$storage_parboiled_rice]);

						if($parboiled > $storage_pb){
							echo "Error : Parboiled Rice cannot be greater than Storage Parboiled Rice. Parboiled Rice: ".$parboiled." Storage Parboiled Rice: ".$storage_pb;
							echo "</br>";
							$redirect = 0;
						}
					}
					
					if(!($column[$active]==0 || $column[$active]==1)){
						echo "Error : Check value of active/inactive column: ".$column[$active];
						echo "</br>";
						$redirect = 0;
					}

					if (
						!isset($column[$id]) ||
						!preg_match('/^[A-Za-z0-9]+$/', $column[$id])
					) {
						echo "Error: Warehouse ID should not contain spaces or any special characters: " . ($column[$id] ?? 'Missing');
						echo "<br>";
						$redirect = 0;
					}

					if (
						!isset($column[$name]) ||
						!preg_match('/^[a-zA-Z0-9_\-\s\/,\.\\&\(\)]+$/', $column[$name])
					) {
						echo "Error : Warehouse Name should only contain letters, numbers, underscores, hyphens, spaces, forward slashes, commas, periods, backslashes, ampersands, and brackets. Given: " . ($column[$name] ?? 'Missing');
						echo "<br>";
						$redirect = 0;
					}
					$Warehouse = new Warehouse;
					filterData($column[$latitude]);
					filterData($column[$longitude]);
					filterData($column[$name]);
					filterData($column[$id]);
					filterData($column[$type]);
					filterData($column[$raw_rice]);
					filterData($column[$parboiled_rice]);
					if($storage_rice >= 0) filterData($column[$storage_rice]);
					if($storage_parboiled_rice >= 0) filterData($column[$storage_parboiled_rice]);
					filterData($column[$warehousetype]);
					filterData($column[$active]);
					$Warehouse->setDistrict(ucwords(strtolower($column[$district])));
					$Warehouse->setLatitude($column[$latitude]);
					$Warehouse->setLongitude($column[$longitude]);
					$Warehouse->setName($column[$name]);
					$Warehouse->setId($column[$id]);
					$Warehouse->setType($column[$type]);
					$Warehouse->setRawRice($column[$raw_rice]);
                    $Warehouse->setParboiledRice($column[$parboiled_rice]);
                    $Warehouse->setStorageRice(isset($column[$storage_rice]) ? $column[$storage_rice] : "0");
                    $Warehouse->setStorageParboiledRice(isset($column[$storage_parboiled_rice]) ? $column[$storage_parboiled_rice] : "0");
					$Warehouse->setWarehousetype($column[$warehousetype]);
					$Warehouse->setActive($column[$active]);
					$checkId = $Warehouse->getId();
					$numrows = 0;
					$stmtCheck = mysqli_prepare($con, "SELECT 1 FROM warehouse WHERE LOWER(id)=LOWER(?)");
					if ($stmtCheck) {
						mysqli_stmt_bind_param($stmtCheck, "s", $checkId);
						mysqli_stmt_execute($stmtCheck);
						$query_result = mysqli_stmt_get_result($stmtCheck);
						if ($query_result) {
							$numrows = mysqli_num_rows($query_result);
						}
						mysqli_stmt_close($stmtCheck);
					}
					if($numrows==0){
						echo "Error : in loading data as Warehouse id doesn't exist : ".htmlspecialchars((string)$column[$id], ENT_QUOTES, 'UTF-8');
						echo "</br>";
						$redirect = 0;
					}
				}
				else{
					for($j=0;$j<count($column);$j++){
						switch($column[$j]){
							case $reverseMapData["district"]:
								$district = $j;
								break;
							case $reverseMapData["latitude"]:
								$latitude = $j;
								break;
							case $reverseMapData["longitude"]:
								$longitude = $j;
								break;
							case $reverseMapData["name"]:
								$name = $j;
								break;
							case $reverseMapData["id"]:
								$id = $j;
								break;
							case $reverseMapData["type"]:
								$type = $j;
								break;
							case $reverseMapData["raw_rice"]:
								$raw_rice = $j;
								break;
                            case $reverseMapData["parboiled_rice"]:
								$parboiled_rice = $j;
								break;
                            case $reverseMapData["storage_rice"]:
								$storage_rice = $j;
								break;
                            case $reverseMapData["storage_parboiled_rice"]:
								$storage_parboiled_rice = $j;
								break;
							case $reverseMapData["warehousetype"]:
								$warehousetype = $j;
								break;
							case $reverseMapData["active"]:
								$active = $j;
								break;
						}
					}
				}
				$i = $i+1;
			}
		}
	//}
	//else{
	//	echo "Error Please Select .csv file";
	//	exit();
	//}
}
catch(Exception $e){
	echo "Error : Please check data in .csv file";
	exit();
}

if($redirect==0){
	exit();
}

try{
	//if (isset($_POST["submit"])){
		$fileName = $_FILES["file"]["tmp_name"];
		if ($_FILES["file"]["size"] > 0) {
			$file = fopen($fileName, "r");
			$i = 0;
			$district = -1;
			$name = -1;
			$id = -1;
			$warehousetype = -1;
			$type = -1;
			$latitude = -1;
			$longitude = -1;
			$raw_rice = -1;
            $parboiled_rice = -1;
            $storage_rice = -1;
            $storage_parboiled_rice = -1;
			$active = -1;
			while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
				if($i>0){
					$Warehouse = new Warehouse;
					filterData($column[$district]);
					filterData($column[$latitude]);
					filterData($column[$longitude]);
					filterData($column[$name]);
					filterData($column[$id]);
					filterData($column[$type]);
					filterData($column[$raw_rice]);
					filterData($column[$parboiled_rice]);
					if($storage_rice >= 0) filterData($column[$storage_rice]);
					if($storage_parboiled_rice >= 0) filterData($column[$storage_parboiled_rice]);
					filterData($column[$warehousetype]);
					filterData($column[$active]);
					$Warehouse->setDistrict($column[$district]);
					$Warehouse->setLatitude($column[$latitude]);
					$Warehouse->setLongitude($column[$longitude]);
					$Warehouse->setName($column[$name]);
					$Warehouse->setId($column[$id]);
					$Warehouse->setType($column[$type]);
					$Warehouse->setRawRice($column[$raw_rice]);
                    $Warehouse->setParboiledRice($column[$parboiled_rice]);
                    $Warehouse->setStorageRice(isset($column[$storage_rice]) ? $column[$storage_rice] : "0");
                    $Warehouse->setStorageParboiledRice(isset($column[$storage_parboiled_rice]) ? $column[$storage_parboiled_rice] : "0");
					$Warehouse->setWarehousetype($column[$warehousetype]);
					$Warehouse->setActive($column[$active]);
					$checkId2 = $Warehouse->getId();
					$numrows = 0;
					$stmtCheck2 = mysqli_prepare($con, "SELECT 1 FROM warehouse WHERE LOWER(id)=LOWER(?)");
					if ($stmtCheck2) {
						mysqli_stmt_bind_param($stmtCheck2, "s", $checkId2);
						mysqli_stmt_execute($stmtCheck2);
						$query_result = mysqli_stmt_get_result($stmtCheck2);
						if ($query_result) {
							$numrows = mysqli_num_rows($query_result);
						}
						mysqli_stmt_close($stmtCheck2);
					}
					if($numrows==0){
						echo "Error : in loading data as Warehouse id doesn't exist : ".htmlspecialchars((string)$column[$id], ENT_QUOTES, 'UTF-8');
						echo "</br>";
						$redirect = 0;
					}
					writeLog("User ->" ." Warehouse Edit -> ". $_SESSION['district_user'] . "| " . $Warehouse->getName());
					$wDistrict = $Warehouse->getDistrict();
					$wName = $Warehouse->getName();
					$wWarehousetype = $Warehouse->getWarehousetype();
					$wType = $Warehouse->getType();
					$wLat = $Warehouse->getLatitude();
					$wLon = $Warehouse->getLongitude();
					$wRawRice = $Warehouse->getRawRice();
					$wParboiledRice = $Warehouse->getParboiledRice();
					$wStorageRice = $Warehouse->getStorageRice();
					$wStorageParboiledRice = $Warehouse->getStorageParboiledRice();
					$wActive = $Warehouse->getActive();
					$wId = $Warehouse->getId();
					$stmtUpdate = mysqli_prepare($con, "UPDATE warehouse SET district = ?, name = ?, warehousetype = ?, type = ?, latitude = ?, longitude = ?, raw_rice = ?, parboiled_rice = ?, storage_rice = ?, storage_parboiled_rice = ?, active = ? WHERE id = ?");
					if ($stmtUpdate) {
						mysqli_stmt_bind_param($stmtUpdate, "ssssssssssss", $wDistrict, $wName, $wWarehousetype, $wType, $wLat, $wLon, $wRawRice, $wParboiledRice, $wStorageRice, $wStorageParboiledRice, $wActive, $wId);
						mysqli_stmt_execute($stmtUpdate);
						mysqli_stmt_close($stmtUpdate);
					}
				}
				else{
					for($j=0;$j<count($column);$j++){
						switch($column[$j]){
							case $reverseMapData["district"]:
								$district = $j;
								break;
							case $reverseMapData["latitude"]:
								$latitude = $j;
								break;
							case $reverseMapData["longitude"]:
								$longitude = $j;
								break;
							case $reverseMapData["name"]:
								$name = $j;
								break;
							case $reverseMapData["id"]:
								$id = $j;
								break;
							case $reverseMapData["type"]:
								$type = $j;
								break;
							case $reverseMapData["raw_rice"]:
								$raw_rice = $j;
								break;
                            case $reverseMapData["parboiled_rice"]:
								$parboiled_rice = $j;
								break;
                            case $reverseMapData["storage_rice"]:
								$storage_rice = $j;
								break;
                            case $reverseMapData["storage_parboiled_rice"]:
								$storage_parboiled_rice = $j;
								break;
							case $reverseMapData["warehousetype"]:
								$warehousetype = $j;
								break;
							case $reverseMapData["active"]:
								$active = $j;
								break;
						}
					}
				}
				$i = $i+1;
			}
			if($redirect==1){
				echo "<script>window.location.href = '../Warehouse.php';</script>";
			}
		}
	//}
	//else{
	//	echo "Error Please Select .csv file";
	//}
}
catch(Exception $e){
	echo "Error : Please check data in  .csv file";
}
} 
else{
    echo "Error : Password or Username is incorrect";
}
?>
<?php require('Fullui.php');  ?>