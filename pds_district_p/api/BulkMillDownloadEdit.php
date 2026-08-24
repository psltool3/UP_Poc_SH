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

$district = $_SESSION['district_district'];

$mapData = [
	"District" => "district",
	"Name of Mill" => "name",
	"Mill ID" => "id",
	"Latitude" => "latitude",
	"Longitude" => "longitude",
	"Milling Process" => "milling_capacity",
	"Active/Not-Active" => "active",
	"Minimum Milling Capacity" => "Revenue_District"
];

// Reverse mapping
$reverseMapData = array_flip($mapData);

// Filter the excel data 
function filterData(&$str){ 
    $str = preg_replace("/\t/", "\\t", $str); 
    $str = preg_replace("/\r?\n/", "\\n", $str); 
    if(strstr($str, '"')) $str = '"' . str_replace('"', '""', $str) . '"'; 
}

// Excel file name for download 
$fileName = "MillData_" . date('d-m-Y') . ".csv"; 

$columns = array();

$query = "SHOW COLUMNS FROM mill";
$result = mysqli_query($con,$query);
$numrows = mysqli_num_rows($result);
if($numrows>0){
	while($row = mysqli_fetch_array($result)){
		if($row['Field']!="uniqueid" && isset($reverseMapData[$row['Field']])){
			array_push($columns,$reverseMapData[$row['Field']]);
		}
	}
}


// Headers for download 
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $fileName . '"');
header('Cache-Control: max-age=0');

// Display column names as first row 
$excelDataColumns = implode(",", array_values($columns)) . "\n";

// Render excel data 
echo $excelDataColumns;

$query = "SELECT * FROM mill WHERE district='$district'";
$result = mysqli_query($con,$query);
$numrows = mysqli_num_rows($result);
if($numrows>0){
	while($row = mysqli_fetch_array($result)){
		for($i=0;$i<count($columns);$i++){
			$headerName = $columns[$i];
			if ($headerName !== "uniqueid" && isset($mapData[$headerName])) {
				$dbField = $mapData[$headerName];
				$val = isset($row[$dbField]) ? $row[$dbField] : "";
				filterData($val);
				echo '"' . $val . '",';
            }
        }
		echo "\n";
	}
}

exit();

?>
