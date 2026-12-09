<?php
require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');

if(!SessionCheck()){
	return;
}

$month = $_POST['month'];
$district = $_POST['district'];
$parts = explode('_', $month);

$year = $parts[0]; 
$month = $parts[1];
$day = $parts[2]; 
$query = "SELECT * FROM optimised_table_leg1 WHERE year='$year' AND month='$month' AND day='$day'";
$result = mysqli_query($con,$query);
$numrow = mysqli_num_rows($result);
$id = "";
if($numrow>0){
	$row = mysqli_fetch_assoc($result);
	$id = $row['id'];
}

$tablename = "optimiseddata_leg1_".$id;
$where = "1";
if ($district != "" && $district != "all") {
    $where = "to_district='$district'";
}
$stmt_tbl = mysqli_prepare($con, "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
mysqli_stmt_bind_param($stmt_tbl, "s", $tablename);
mysqli_stmt_execute($stmt_tbl);
$res_tbl = mysqli_stmt_get_result($stmt_tbl);
$result = false;
if ($tblRow = mysqli_fetch_row($res_tbl)) {
    $validTable = $tblRow[0];
    if ($where === "1") {
        $result = $con->query("SELECT DISTINCT from_id,from_name FROM `$validTable` WHERE 1");
    } else {
        $stmt_q = mysqli_prepare($con, "SELECT DISTINCT from_id,from_name FROM `$validTable` WHERE to_district=?");
        mysqli_stmt_bind_param($stmt_q, "s", $district);
        mysqli_stmt_execute($stmt_q);
        $result = mysqli_stmt_get_result($stmt_q);
    }
}

if ($result && $result->num_rows > 0) {
    $rows = array();
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode($rows);
} else {
    echo json_encode(array());
}
?>