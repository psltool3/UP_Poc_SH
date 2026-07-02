<?php
require('../util/Connection.php');
require('../structures/PC.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
ini_set('max_execution_time', 3000);
require('../util/Logger.php');
session_start();
require('../util/Security.php');
require ('../util/Encryption.php');

$nonceValue = 'nonce_value';

require('Header.php');

$mapData = [
    "PC_District" => "district",
    "PC_Name" => "name",
    "PC_ID" => "id",
    "PC_Revenue_District" => "agency_name",
    "PC_Latitude" => "latitude",
    "PC_Longitude" => "longitude",
    "Paddy_Procurement" => "paddy",
    "Active/Not-Active" => "active"
];

// Reverse mapping
$reverseMapData = array_flip($mapData);

$person = new Login;
$person->setUsername($_POST["username"]);
$Encryption = new Encryption();
$person->setPassword($Encryption->decrypt($_POST["password"], $nonceValue));

if($_SESSION['user']!=$person->getUsername()){
    echo "User is logged in with different username and password";
    return;
}

$query = "SELECT * FROM login WHERE username='".$person->getUsername()."'";
$result = mysqli_query($con,$query);
$row = mysqli_fetch_assoc($result);

$dbHashedPassword = $row['password'];

if(password_verify($person->getPassword(), $dbHashedPassword)){
$districts = [];
$query = "SELECT name FROM districts WHERE 1";
$result = mysqli_query($con,$query);
$numrows = mysqli_num_rows($result);

if($numrows>0){
    while($row=mysqli_fetch_assoc($result)){
        array_push($districts,$row["name"]);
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
            $agency_name = -1;
            $latitude = -1;
            $longitude = -1;
            $paddy = -1;
            $active = -1;

            while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
                if($i>0){
                    if($district<0 or $name<0 or $id<0 or $agency_name<0 or $latitude<0 or $longitude<0 or $paddy<0 or $active<0){
                        $missing = [];
                        if($district < 0) $missing[] = "PC_District";
                        if($name < 0) $missing[] = "PC_Name";
                        if($id < 0) $missing[] = "PC_ID";
                        if($agency_name < 0) $missing[] = "Agency_Name";
                        if($latitude < 0) $missing[] = "PC_Latitude";
                        if($longitude < 0) $missing[] = "PC_Longitude";
                        if($paddy < 0) $missing[] = "Paddy_Procurement";
                        if($active < 0) $missing[] = "Active/Not-Active";
                        echo "Error : You have modified Template Header. Missing: " . implode(", ", $missing);
                        exit();
                    }
                    if(!isValidCoordinate($column[$latitude],'latitude') or !isValidCoordinate($column[$longitude],'longitude')){
                        echo "Error : Check Latitude and Longitude Value Latitude: ".$column[$latitude]." Longitude: ".$column[$longitude];
                        echo "</br>";
                        $redirect = 0;
                    }

                    if(!isStringNumber($column[$paddy])){
                        echo "Error : Check Paddy Value: ".$column[$paddy];
                        echo "</br>";
                        $redirect = 0;
                    }
                    
                    if (!is_numeric($column[$latitude]) || $column[$latitude] >= 40) {
						echo "Error : Latitude must be less than 40. Given: " . $column[$latitude];
						echo "</br>";
						$redirect = 0;
					}

					// Longitude check (must be more than 65)
					if (!is_numeric($column[$longitude]) || $column[$longitude] <= 65) {
						echo "Error : Longitude must be more than 65. Given: " . $column[$longitude];
						echo "</br>";
						$redirect = 0;
					}
					if (
						!isset($column[$id]) ||
						!preg_match('/^[A-Za-z0-9]+$/', $column[$id])
					) {
						echo "Error: PC ID should not contain spaces or any special characters: " . ($column[$id] ?? 'Missing');
						echo "<br>";
						$redirect = 0;
					}	

					if (
						!isset($column[$name]) ||
						!preg_match('/^[a-zA-Z0-9_\-\s\/,\.\\&\(\)]+$/', $column[$name])
					) {
						echo "Error : PC Name should only contain letters, numbers, underscores, hyphens, spaces, forward slashes, commas, periods, backslashes, ampersands, and brackets. Given: " . ($column[$name] ?? 'Missing');
						echo "<br>";
						$redirect = 0;
					}

					if (
						!isset($column[$agency_name]) ||
						!preg_match('/^[a-zA-Z0-9_\-\s\/,\.\\&\(\)]+$/', $column[$agency_name])
					) {
						echo "Error : Agency Name should only contain letters, numbers, underscores, hyphens, spaces, forward slashes, commas, periods, backslashes, ampersands, and brackets. Given: " . ($column[$agency_name] ?? 'Missing');
						echo "<br>";
						$redirect = 0;
					}

                    if(!in_array($column[$district], $districts)){
                        echo "Error : Check District Name: ".$column[$district];
                        echo "</br>";
                        $redirect = 0;
                    }
                    if(!($column[$active]==0 || $column[$active]==1)){
                        echo "Error : Check value of active/inactive column: ".$column[$active];
                        echo "</br>";
                        $redirect = 0;
                    }
                    $PC = new PC;
                    filterData($column[$latitude]);
                    filterData($column[$longitude]);
                    filterData($column[$name]);
                    filterData($column[$id]);
                    filterData($column[$agency_name]);
                    filterData($column[$paddy]);
                    filterData($column[$active]);

                    $PC->setDistrict(ucwords(strtolower($column[$district])));
                    $PC->setLatitude($column[$latitude]);
                    $PC->setLongitude($column[$longitude]);
                    $PC->setName($column[$name]);
                    $PC->setId($column[$id]);
                    $PC->setAgencyName($column[$agency_name]);
                    $PC->setPaddy($column[$paddy]);
                    $PC->setActive($column[$active]);
                    $query_check = $PC->checkEdit($PC);
                    $query_result = mysqli_query($con, $query_check);
                    $numrows = mysqli_num_rows($query_result);
                    if($numrows==0){
                        echo "Error : in loading data as PC id doesn't exist : ".$column[$id];
                        echo "</br>";
                        $redirect = 0;
                    }
                }
                else{
                    for($j=0;$j<count($column);$j++){
                        switch(trim($column[$j])){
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
                            case $reverseMapData["agency_name"]:
                                $agency_name = $j;
                                break;
                            case $reverseMapData["paddy"]:
                                $paddy = $j;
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
    //  echo "Error Please Select .csv file";
    //  exit();
    //  //}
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
            $agency_name = -1;
            $latitude = -1;
            $longitude = -1;
            $paddy = -1;
            $active = -1;

            while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
                if($i>0){
                    $PC = new PC;
                    filterData($column[$district]);
                    filterData($column[$latitude]);
                    filterData($column[$longitude]);
                    filterData($column[$name]);
                    filterData($column[$id]);
                    filterData($column[$agency_name]);
                    filterData($column[$paddy]);
                    filterData($column[$active]);

                    $PC->setDistrict($column[$district]);
                    $PC->setLatitude($column[$latitude]);
                    $PC->setLongitude($column[$longitude]);
                    $PC->setName($column[$name]);
                    $PC->setId($column[$id]);
                    $PC->setAgencyName($column[$agency_name]);
                    $PC->setPaddy($column[$paddy]);
                    $PC->setActive($column[$active]);
                    $query_check = $PC->checkEdit($PC);
                    $query_result = mysqli_query($con, $query_check);
                    $numrows = mysqli_num_rows($query_result);
                    if($numrows==0){
                        echo "Error : in loading data as PC id doesn't exist : ".$column[$id];
                        echo "</br>";
                        $redirect = 0;
                    }
                    writeLog("User ->" ." PC Edit -> ". $_SESSION['user'] . "| " . $PC->getName());
                    $query_update = $PC->updateEdit($PC);
                    mysqli_query($con, $query_update);
                }
                else{
                    for($j=0;$j<count($column);$j++){
                        switch(trim($column[$j])){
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
                            case $reverseMapData["agency_name"]:
                                $agency_name = $j;
                                break;
                            case $reverseMapData["paddy"]:
                                $paddy = $j;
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
                echo "<script>window.location.href = '../PC.php';</script>";
            }
        }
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