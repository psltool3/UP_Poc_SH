<?php
require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');

if(!SessionCheck()){
	return;
}

$id = "";
if (isset($_POST['month']) && !empty($_POST['month'])) {
	$month_full = $_POST['month'];
	$parts = explode('_', $month_full);
	if (count($parts) >= 3) {
		$year = $parts[0]; 
		$month = $parts[1];
		$day = $parts[2];
		$query = "SELECT * FROM optimised_table_leg1 WHERE month='$month' AND year='$year' AND day='$day'";
		$result = mysqli_query($con, $query);
		if ($result && mysqli_num_rows($result) > 0) {
			$row = mysqli_fetch_assoc($result);
			$id = $row['id'];
		}
	}
}

if (empty($id)) {
	$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
	$result = mysqli_query($con, $query);
	if ($result && mysqli_num_rows($result) > 0) {
		$row = mysqli_fetch_assoc($result);
		$id = $row['id'];
	}
}

$tablename = "optimiseddata_leg1_" . $id;

$result = $con->query("SHOW TABLES LIKE '$tablename'");

if (!$result || $result->num_rows == 0) {
	$resultarray = [];
	$resultarray["totalids"] = 0;
	$resultarray["totalidsreviewed"] = 0;
	$resultarray["totalidsrequested"] = 0;
	$resultarray["totalidsapproved"] = 0;
	echo json_encode($resultarray);
	exit();
} 

$query = "SELECT from_district FROM " . $tablename . " WHERE 1";
$result = mysqli_query($con, $query);
$totalids = $result ? mysqli_num_rows($result) : 0;

$query = "SELECT approve_district FROM " . $tablename . " WHERE (approve_district='yes' OR approve_district='no' OR approve_district='same')";
$result = mysqli_query($con, $query);
$totalidsreviewed = $result ? mysqli_num_rows($result) : 0;

$query = "SELECT new_id_district FROM " . $tablename . " WHERE (approve_admin='no') OR (approve_district='yes' AND approve_admin='yes')";
$result = mysqli_query($con, $query);
$totalidsrequested = $result ? mysqli_num_rows($result) : 0;

$query = "SELECT approve_admin FROM " . $tablename . " WHERE approve_admin='yes'";
$result = mysqli_query($con, $query);
$totalidsapproved = $result ? mysqli_num_rows($result) : 0;
							
$resultarray = [];
$resultarray["totalids"] = $totalids;
$resultarray["totalidsreviewed"] = $totalidsreviewed;
$resultarray["totalidsrequested"] = $totalidsrequested;
$resultarray["totalidsapproved"] = $totalidsapproved;
echo json_encode($resultarray);

?>