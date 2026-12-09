<?php
require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');

if(!SessionCheck()){
	return;
}

$month_full = $_POST['month'] ?? '';
$parts = explode('_', $month_full);

if (count($parts) < 3) {
	$resultarray = [
		"totalids" => 0,
		"totalidsreviewed" => 0,
		"totalidsrequested" => 0,
		"totalidsapproved" => 0
	];
	echo json_encode($resultarray);
	exit();
}

$year = $parts[0]; 
$month = $parts[1];
$day = $parts[2];

$stmt_opt = $con->prepare("SELECT id FROM optimised_table WHERE month = ? AND year = ? AND day = ?");
$stmt_opt->bind_param("sss", $month, $year, $day);
$stmt_opt->execute();
$opt_res = $stmt_opt->get_result();

$id = "";
if ($row = $opt_res->fetch_assoc()) {
	$id = $row['id'];
}
$stmt_opt->close();

if (empty($id) || !preg_match('/^[a-zA-Z0-9_]+$/', $id)) {
	$resultarray = [
		"totalids" => 0,
		"totalidsreviewed" => 0,
		"totalidsrequested" => 0,
		"totalidsapproved" => 0
	];
	echo json_encode($resultarray);
	exit();
}

$tablename = "optimiseddata_" . $id;

$validTable = null;
$stmt_tbl = $con->prepare("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
if ($stmt_tbl) {
	$stmt_tbl->bind_param("s", $tablename);
	$stmt_tbl->execute();
	$result = $stmt_tbl->get_result();
	if ($result && ($tblRow = $result->fetch_row())) {
		$validTable = $tblRow[0];
	}
	$stmt_tbl->close();
}

if (!$validTable) {
	$resultarray = [];
	$resultarray["totalids"] = 0;
	$resultarray["totalidsreviewed"] = 0;
	$resultarray["totalidsrequested"] = 0;
	$resultarray["totalidsapproved"] = 0;
	echo json_encode($resultarray);
	exit();
}

$query = "SELECT from_district FROM `" . $validTable . "` WHERE 1";
$result = mysqli_query($con, $query);
$totalids = mysqli_num_rows($result);

$query = "SELECT approve_district FROM `" . $validTable . "` WHERE (approve_district='yes' OR approve_district='no' OR approve_district='same')";
$result = mysqli_query($con, $query);
$totalidsreviewed = mysqli_num_rows($result);

$query = "SELECT new_id_district FROM `" . $validTable . "` WHERE (approve_admin='no') OR (approve_district='yes' AND approve_admin='yes')";
$result = mysqli_query($con, $query);
$totalidsrequested = mysqli_num_rows($result);

$query = "SELECT approve_admin FROM `" . $validTable . "` WHERE approve_admin='yes'";
$result = mysqli_query($con,$query);
$totalidsapproved = mysqli_num_rows($result);
							
$resultarray = [];
$resultarray["totalids"] = $totalids;
$resultarray["totalidsreviewed"] = $totalidsreviewed;
$resultarray["totalidsrequested"] = $totalidsrequested;
$resultarray["totalidsapproved"] = $totalidsapproved;
echo json_encode($resultarray);

?>