<?php
require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');

if(!SessionCheck()){
	return;
}

$month_raw = $_POST['month'] ?? '';
$district = $_POST['district'] ?? '';
$parts = explode('_', $month_raw);

if (count($parts) < 3) {
    echo json_encode(array());
    return;
}

$year = $parts[0]; 
$month = $parts[1];
$day = $parts[2]; 

$stmt_opt = $con->prepare("SELECT id FROM optimised_table WHERE year = ? AND month = ? AND day = ?");
$stmt_opt->bind_param("sss", $year, $month, $day);
$stmt_opt->execute();
$opt_res = $stmt_opt->get_result();

$id = "";
if ($row = $opt_res->fetch_assoc()) {
    $id = $row['id'];
}
$stmt_opt->close();

if (empty($id) || !preg_match('/^[a-zA-Z0-9_]+$/', $id)) {
    echo json_encode(array());
    return;
}

$tablename = "optimiseddata_" . $id;
$validTable = null;
$stmt_tbl = $con->prepare("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
if ($stmt_tbl) {
    $stmt_tbl->bind_param("s", $tablename);
    $stmt_tbl->execute();
    $res_tbl = $stmt_tbl->get_result();
    if ($res_tbl && ($tblRow = $res_tbl->fetch_row())) {
        $validTable = $tblRow[0];
    }
    $stmt_tbl->close();
}

if (!$validTable) {
    echo json_encode(array());
    return;
}

$stmt = $con->prepare("SELECT DISTINCT from_id, from_name FROM `" . $validTable . "` WHERE to_district = ?");
$stmt->bind_param("s", $district);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $rows = array();
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode($rows);
} else {
    echo json_encode(array());
}
$stmt->close();
?>