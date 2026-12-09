<?php
require('../util/Connection.php');
require('../structures/Warehouse.php');
require('../util/SessionFunction.php');
if (!SessionCheck()) { http_response_code(403); exit('Unauthorized access.'); }
require('../structures/Login.php');
ini_set('max_execution_time', 3000);
require('../util/Logger.php');
require('../util/Security.php');
require('../util/Encryption.php');
$nonceValue = 'nonce_value';

require('Header.php');

$mapData = [
    "District" => "district",
    "Name of Warehouse" => "name",
    "Warehouse ID" => "id",
    "Revenue District" => "agency_name",
    "Warehouse Type (CWC/SWC)" => "warehousetype",
    "Latitude" => "latitude",
    "Longitude" => "longitude",
    "Warehouse_Capacity_Available" => "Warehouse_Capacity_Available",
    "Active/Not-Active" => "active"
];

// Reverse mapping
$reverseMapData = array_flip($mapData);

$person = new Login;
$person->setUsername($_POST["username"]);
$Encryption = new Encryption();
$person->setPassword($Encryption->decrypt($_POST["password"], $nonceValue));

if ($_SESSION['user'] != $person->getUsername()) {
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
if (password_verify($person->getPassword(), $dbHashedPassword)) {
    $districts = [];
    $query = "SELECT name FROM districts WHERE 1";
    $result = mysqli_query($con, $query);
    $numrows = mysqli_num_rows($result);
    if ($numrows > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            array_push($districts, $row["name"]);
        }
    }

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


    // Filter the excel data 
    function filterData(&$str)
    {
        $str = str_replace("\t", "", $str);
    }

    $redirect = 1;

    try {
        //if (isset($_POST["submit"])){
        $fileName = $_FILES["file"]["tmp_name"];
        if ($_FILES["file"]["size"] > 0) {
            $file = fopen($fileName, "r");
            $i = 0;
            $district = -1;
            $name = -1;
            $id = -1;
            $agency_name = -1;
            $warehousetype = -1;
            $latitude = -1;
            $longitude = -1;
            $Warehouse_Capacity_Available = -1;
            $active = -1;
            while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
                if ($i > 0) {
                    if ($district < 0 or $name < 0 or $id < 0 or $latitude < 0 or $longitude < 0 or $warehousetype < 0 or $active < 0 or $agency_name < 0 or $Warehouse_Capacity_Available < 0) {
                        echo "Error : You have modified Template Header, please check";
                        exit();
                    }
                    if (!isValidCoordinate($column[$latitude], 'latitude') or !isValidCoordinate($column[$longitude], 'longitude')) {
                        echo "Error : Check Latitude and Longitude Value Latitude: " . $column[$latitude] . " Longitude: " . $column[$longitude];
                        echo "</br>";
                        $redirect = 0;
                    }

                    if (!in_array($column[$district], $districts)) {
                        echo "Error : Check District Name: " . $column[$district];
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

                    if (
                        !isset($column[$agency_name]) ||
                        !preg_match('/^[a-zA-Z0-9_\-\s\/,\.\\&\(\)]+$/', $column[$agency_name])
                    ) {
                        echo "Error : Agency Name should only contain letters, numbers, underscores, hyphens, spaces, forward slashes, commas, periods, backslashes, ampersands, and brackets. Given: " . ($column[$agency_name] ?? 'Missing');
                        echo "<br>";
                        $redirect = 0;
                    }

                    if (!isStringNumber($column[$Warehouse_Capacity_Available])) {
                        echo "Error : Check Warehouse Capacity Value: " . $column[$Warehouse_Capacity_Available];
                        echo "</br>";
                        $redirect = 0;
                    }





                    if (!($column[$active] == 0 || $column[$active] == 1)) {
                        echo "Error : Check value of active/inactive column: " . $column[$active];
                        echo "</br>";
                        $redirect = 0;
                    }
                } else {
                    for ($j = 0; $j < count($column); $j++) {
                        switch ($column[$j]) {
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
                            case $reverseMapData["warehousetype"]:
                                $warehousetype = $j;
                                break;
                            case $reverseMapData["Warehouse_Capacity_Available"]:
                                $Warehouse_Capacity_Available = $j;
                                break;
                            case $reverseMapData["active"]:
                                $active = $j;
                                break;
                        }
                    }
                }
                $i = $i + 1;
            }
        }
        //}
        //else{
        //echo "Error Please Select .csv file";
        //exit();
        //}
    } catch (Exception $e) {
        echo "Error : Please check data in .csv file";
        exit();
    }

    if ($redirect == 0) {
        exit();
    }

    try {
        //if (isset($_POST["submit"])){
        $fileName = $_FILES["file"]["tmp_name"];
        if ($_FILES["file"]["size"] > 0) {
            $file = fopen($fileName, "r");
            $i = 0;
            $district = -1;
            $name = -1;
            $id = -1;
            $agency_name = -1;
            $warehousetype = -1;
            $latitude = -1;
            $longitude = -1;
            $Warehouse_Capacity_Available = -1;
            $active = -1;

            while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
                if ($i > 0) {
                    if ($district < 0 or $name < 0 or $id < 0 or $latitude < 0 or $longitude < 0 or $warehousetype < 0 or $active < 0 or $agency_name < 0 or $Warehouse_Capacity_Available < 0) {
                        echo "Error : You have modified Template Header, please check";
                        exit();
                    }
                    $Warehouse = new Warehouse;
                    filterData($column[$district]);
                    filterData($column[$latitude]);
                    filterData($column[$longitude]);
                    filterData($column[$name]);
                    filterData($column[$id]);
                    filterData($column[$warehousetype]);
                    filterData($column[$agency_name]);
                    filterData($column[$Warehouse_Capacity_Available]);
                    filterData($column[$active]);

                    $Warehouse->setDistrict($column[$district]);
                    $Warehouse->setLatitude($column[$latitude]);
                    $Warehouse->setLongitude($column[$longitude]);
                    $Warehouse->setName($column[$name]);
                    $Warehouse->setId($column[$id]);
                    $Warehouse->setWarehousetype($column[$warehousetype]);
                    $Warehouse->setAgencyName($column[$agency_name]);
                    $Warehouse->setWarehouseCapacityAvailable($column[$Warehouse_Capacity_Available]);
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
                    if ($numrows == 0) {
                        echo "Error : in loading data as Warehouse id doesn't exist : " . htmlspecialchars((string)$column[$id], ENT_QUOTES, 'UTF-8');
                        echo "</br>";
                        $redirect = 0;
                    }
                    writeLog("User ->" . " Warehouse Edit -> " . $_SESSION['user'] . "| " . $Warehouse->getName());
                    $wDistrict = $Warehouse->getDistrict();
                    $wName = $Warehouse->getName();
                    $wAgency = $Warehouse->getAgencyName();
                    $wType = $Warehouse->getWarehousetype();
                    $wLat = $Warehouse->getLatitude();
                    $wLon = $Warehouse->getLongitude();
                    $wCap = $Warehouse->getWarehouseCapacityAvailable();
                    $wActive = $Warehouse->getActive();
                    $wId = $Warehouse->getId();
                    $stmtUpdate = mysqli_prepare($con, "UPDATE warehouse SET district = ?, name = ?, agency_name = ?, warehousetype = ?, latitude = ?, longitude = ?, Warehouse_Capacity_Available = ?, active = ? WHERE id = ?");
                    if ($stmtUpdate) {
                        mysqli_stmt_bind_param($stmtUpdate, "sssssssss", $wDistrict, $wName, $wAgency, $wType, $wLat, $wLon, $wCap, $wActive, $wId);
                        mysqli_stmt_execute($stmtUpdate);
                        mysqli_stmt_close($stmtUpdate);
                    }
                } else {
                    for ($j = 0; $j < count($column); $j++) {
                        switch ($column[$j]) {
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
                            case $reverseMapData["warehousetype"]:
                                $warehousetype = $j;
                                break;
                            case $reverseMapData["Warehouse_Capacity_Available"]:
                                $Warehouse_Capacity_Available = $j;
                                break;
                            case $reverseMapData["active"]:
                                $active = $j;
                                break;
                        }
                    }
                }
                $i = $i + 1;
            }
            if ($redirect == 1) {
                echo "<script>window.location.href = '../Warehouse.php';</script>";
            }
        }

    } catch (Exception $e) {
        echo "Error : Please check data in  .csv file";
    }
} else {
    echo "Error : Password or Username is incorrect";
}

?>
<?php require('Fullui.php'); ?>