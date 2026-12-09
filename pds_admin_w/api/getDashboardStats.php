<?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
if (!SessionCheck()) { http_response_code(403); exit('Unauthorized access.'); }

$response = [];

// Total Procurement (PC Count)
$query = "SELECT COUNT(*) as count FROM pc";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$response['total_pc'] = $row['count'];

// Total District
$query = "SELECT COUNT(*) as count FROM districts";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$response['total_district'] = $row['count'];

// Total Mill
$query = "SELECT COUNT(*) as count FROM mill";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$response['total_mill'] = $row['count'];

// Procurement Paddy (Sum)
$query = "SELECT SUM(CAST(PC_Paddy AS DECIMAL(15,2))) as sum FROM pc";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$response['procurement_paddy'] = $row['sum'] ?? 0;

// Milling Capacity (Sum)
$query = "SELECT SUM(CAST(milling_capacity AS DECIMAL(15,2))) as sum FROM mill";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$response['milling_capacity'] = $row['sum'] ?? 0;

echo json_encode($response);
?>
