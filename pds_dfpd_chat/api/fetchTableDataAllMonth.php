<?php
require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');

if(!SessionCheck()){
	//return;
}
$message = "";
$year = $_POST['year'];
$month = $_POST['month'];
$day = $_POST['day'];
$stmtOpt = mysqli_prepare($con, "SELECT * FROM optimised_table WHERE year=? AND month=? AND day=?");
$result = false;
if ($stmtOpt) {
	mysqli_stmt_bind_param($stmtOpt, "sss", $year, $month, $day);
	mysqli_stmt_execute($stmtOpt);
	$result = mysqli_stmt_get_result($stmtOpt);
}
$response = array();
$response_data = array();
while($row = mysqli_fetch_array($result))
{
	$temp = array();
	$temp["year"] = $row["year"];
	$temp["month"] = $row["month"];
	$temp["day"] = $row["day"];
	$temp["id"] = $row["id"];
	$temp["last_updated"] = $row["last_updated"];
	array_push($response,$temp);
		$optTable = "optimiseddata_" . $row["id"];
	$validTable = null;
	if (!empty($row["id"]) && preg_match('/^[a-zA-Z0-9_]+$/', $row["id"])) {
		$stmt_tbl = mysqli_prepare($con, "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
		if ($stmt_tbl) {
			mysqli_stmt_bind_param($stmt_tbl, "s", $optTable);
			mysqli_stmt_execute($stmt_tbl);
			$res_tbl = mysqli_stmt_get_result($stmt_tbl);
			if ($res_tbl && ($tblRow = mysqli_fetch_row($res_tbl))) { $validTable = $tblRow[0]; }
			mysqli_stmt_close($stmt_tbl);
		}
	}
	$numrows_count = 0;
	if ($validTable) {
		$result_count = mysqli_query($con, "SELECT 1 FROM `" . $validTable . "` WHERE status<>'implemented' OR status IS NULL");
		if ($result_count) { $numrows_count = mysqli_num_rows($result_count); }
	}
	if($numrows_count!=0){
		$message = "Please implemenetd all tags of leg2 first";
	}
}
if(count($response)==0){
	$message = "First optimized the leg2 for this month";
}
$response_data["data"] = $response;
$response_data["message"] = $message;
header('Content-Type: application/json; charset=utf-8');
echo json_encode($response_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

?>