<?php
require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');

if(!SessionCheck()){
	return;
}

$district = $_SESSION['district_district'];
$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
$result = mysqli_query($con,$query);
$numrow = mysqli_num_rows($result);
$id = "";
$rolled_out = "0";
if($numrow>0){
	$row = mysqli_fetch_assoc($result);
	$id = $row['id'];
	$rolled_out = isset($row['rolled_out']) ? $row['rolled_out'] : "0";
}

if ($rolled_out != '1' || empty($id)) {
	echo json_encode(array());
	return;
}

$tablename = "optimiseddata_leg1_".$id;
$stmt_tbl = mysqli_prepare($con, "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
mysqli_stmt_bind_param($stmt_tbl, "s", $tablename);
mysqli_stmt_execute($stmt_tbl);
$res_tbl = mysqli_stmt_get_result($stmt_tbl);
$result = false;
if ($tblRow = mysqli_fetch_row($res_tbl)) {
    $validTable = $tblRow[0];
    $stmt_q = mysqli_prepare($con, "SELECT DISTINCT from_id FROM `$validTable` WHERE to_district=?");
    mysqli_stmt_bind_param($stmt_q, "s", $district);
    mysqli_stmt_execute($stmt_q);
    $result = mysqli_stmt_get_result($stmt_q);
}

if ($result && $result->num_rows > 0) {
    $rows = array();
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode($rows);
}
?>
