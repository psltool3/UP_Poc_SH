<?php
require('../util/Connection.php');
require('../structures/PC.php');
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
        array_push($districts,$row["name"]);
    }
}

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
                    if (!is_numeric($column[$latitude]) || $column[$latitude] <= 0 || $column[$latitude] >= 45) {
                        echo "Error : Latitude must be greater than 0 and less than 45<br>";
                        $redirect = 0;
                    }

                    if (!is_numeric($column[$longitude]) || $column[$longitude] <= 65) {
                        echo "Error : Longitude must be more than 65<br>";
                        $redirect = 0;
                    }

                    if (!isStringNumber($column[$paddy]) || floatval($column[$paddy]) < 0) {
                        echo "Error : Check Paddy Value (Paddy procurement must not be negative)<br>";
                        $redirect = 0;
                    }

                    if (
                        !isset($column[$id]) ||
                        !preg_match('/^[A-Za-z0-9]+$/', $column[$id])
                    ) {
                        echo "Error: PC ID should not contain spaces or any special characters: " . ($column[$id] ?? 'Missing') . "<br>";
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
                    $checkId = $PC->getId();
                    $numrows = 0;
                    $stmtCheck = mysqli_prepare($con, "SELECT 1 FROM pc1 WHERE LOWER(PC_ID)=LOWER(?)");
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
                        echo "Error : in loading data as PC id doesn't exist : ".htmlspecialchars((string)$column[$id], ENT_QUOTES, 'UTF-8');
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
                    $checkId2 = $PC->getId();
                    $numrows = 0;
                    $stmtCheck2 = mysqli_prepare($con, "SELECT 1 FROM pc1 WHERE LOWER(PC_ID)=LOWER(?)");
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
                        echo "Error : in loading data as PC id doesn't exist : ".htmlspecialchars((string)$column[$id], ENT_QUOTES, 'UTF-8');
                        echo "</br>";
                        $redirect = 0;
                    }
                    writeLog("User ->" ." PC Edit -> ". $_SESSION['user'] . "| " . $PC->getName());
                    $pDistrict = $PC->getDistrict();
                    $pName = $PC->getName();
                    $pAgencyName = $PC->getAgencyName();
                    $pLat = $PC->getLatitude();
                    $pLon = $PC->getLongitude();
                    $pPaddy = $PC->getPaddy();
                    $pActive = $PC->getActive();
                    $pId = $PC->getId();
                    $stmtUpdate = mysqli_prepare($con, "UPDATE pc1 SET PC_District = ?, PC_Name = ?, Agency_Name = ?, PC_Lat = ?, PC_Long = ?, PC_Paddy = ?, active = ? WHERE PC_ID = ?");
                    if ($stmtUpdate) {
                        mysqli_stmt_bind_param($stmtUpdate, "ssssssss", $pDistrict, $pName, $pAgencyName, $pLat, $pLon, $pPaddy, $pActive, $pId);
                        mysqli_stmt_execute($stmtUpdate);
                        mysqli_stmt_close($stmtUpdate);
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