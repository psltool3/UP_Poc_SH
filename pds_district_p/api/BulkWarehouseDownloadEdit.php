<?php
require('../util/Connection.php');
require('../structures/Warehouse.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
if (!SessionCheck()) {
	http_response_code(403);
	exit("Unauthorized access.");
}
ini_set('max_execution_time', 3000);
require('../util/Logger.php');
require('../util/Security.php');
require ('../util/Encryption.php');
$nonceValue = 'nonce_value';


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
$district = $_SESSION['district_district'];


// Filter the excel data 
function filterData(&$str){ 
    $str = preg_replace("/\t/", "\\t", $str); 
    $str = preg_replace("/\r?\n/", "\\n", $str); 
    if(strstr($str, '"')) $str = '"' . str_replace('"', '""', $str) . '"'; 
}

// Excel file name for download 
$fileName = "WarehouseData_" . date('d-m-Y') . ".csv"; 

$columns = array();

$query = "SHOW COLUMNS FROM warehouse";
$result = mysqli_query($con,$query);
$numrows = mysqli_num_rows($result);
if($numrows>0){
	while($row = mysqli_fetch_array($result)){
		if($row['Field']!="uniqueid"){
			array_push($columns,$reverseMapData[$row['Field']]);
		}
	}
}


// Headers for download 
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment;filename="' . $fileName . '"');
header('Cache-Control: max-age=0');

$output = fopen('php://output', 'w');
fputcsv($output, array_values($columns));

$stmt = mysqli_prepare($con, "SELECT * FROM warehouse WHERE district=?");
if ($stmt) {
	mysqli_stmt_bind_param($stmt, "s", $district);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);
	if ($result && mysqli_num_rows($result) > 0) {
		while ($row = mysqli_fetch_array($result)) {
			$rowData = array();
			for ($i = 0; $i < count($columns); $i++) {
				if ($columns[$i] !== "uniqueid") {
					$rowData[] = $row[$mapData[$columns[$i]]] ?? '';
				}
			}
			fputcsv($output, $rowData);
		}
	}
	mysqli_stmt_close($stmt);
}
fclose($output);



exit();

?>