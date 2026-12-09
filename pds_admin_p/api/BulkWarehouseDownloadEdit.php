<?php
require('../util/Connection.php');
require('../structures/Warehouse.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');
require('../util/Security.php');
require('../util/Encryption.php');
require('../util/Logger.php');
$nonceValue = 'nonce_value';

if (!SessionCheck()) {
    http_response_code(403);
    exit("Unauthorized access.");
}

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


// Filter the excel data 
function filterData(&$str)
{
    $str = preg_replace("/\t/", "\\t", $str);
    $str = preg_replace("/\r?\n/", "\\n", $str);
    if (strstr($str, '"'))
        $str = '"' . str_replace('"', '""', $str) . '"';
}

// Excel file name for download 
$fileName = "WarehouseData_" . date('d-m-Y') . ".csv";

$columns = array();

$query = "SHOW COLUMNS FROM warehouse";
$result = mysqli_query($con, $query);
$numrows = mysqli_num_rows($result);
if ($numrows > 0) {
    while ($row = mysqli_fetch_array($result)) {
        if ($row['Field'] != "uniqueid" && isset($reverseMapData[$row['Field']])) {
            array_push($columns, $reverseMapData[$row['Field']]);
        }
    }
}

// Headers for download 
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$fileName\"");

$output = fopen('php://output', 'w');
fputcsv($output, array_values($columns));

// Get records from the database 
$query = "SELECT * FROM warehouse WHERE 1 ORDER BY district";
$result = mysqli_query($con, $query);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $lineData = array();
        foreach ($columns as $header) {
            $columnName = $mapData[$header];
            $lineData[] = $row[$columnName] ?? '';
        }
        fputcsv($output, $lineData);
    }
}
fclose($output);

exit();

?>