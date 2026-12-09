<?php
require('../util/Connection.php');
require('../structures/PC.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Security.php');
require ('../util/Encryption.php');
require('../util/Logger.php');
$nonceValue = 'nonce_value';

if(!SessionCheck()){
	http_response_code(403);
	exit("Unauthorized access.");
}

$district = $_SESSION['district_district'];

$mapData = [
    "PC_District" => "PC_District",
    "PC_Name" => "PC_Name",
    "PC_ID" => "PC_ID",
    "Agency_Name" => "Agency_Name",
    "PC_Latitude" => "PC_Lat",
    "PC_Longitude" => "PC_Long",
    "Paddy_Procurement" => "PC_Paddy",
	"Active/Not-Active" => "active"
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
$fileName = "PCData_" . date('d-m-Y') . ".csv"; 

$columns = array();

$query = "SHOW COLUMNS FROM pc1";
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

$stmt = mysqli_prepare($con, "SELECT * FROM pc1 WHERE PC_District=?");
if ($stmt) {
	mysqli_stmt_bind_param($stmt, "s", $district);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);
	if ($result && mysqli_num_rows($result) > 0) {
		while ($row = mysqli_fetch_array($result)) {
			for ($i = 0; $i < count($columns); $i++) {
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
	mysqli_stmt_close($stmt);
}

exit();

?>
