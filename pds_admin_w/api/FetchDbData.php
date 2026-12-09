<?php
require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');

if (!SessionCheck()) {
	return;
}

$reviewed = "";
$approved = "";
$from_id = "";
$to_id = "";

if (isset($_POST['fromid'])) {
	$from_id = $_POST['fromid'];
}

if (isset($_POST['toid'])) {
	$to_id = $_POST['toid'];
}

if (isset($_POST['approved'])) {
	$approved = $_POST['approved'];
}

if (isset($_POST['reviewed'])) {
	$reviewed = $_POST['reviewed'];
}

$month_full = $_POST['month'];
$district = $_POST['district'];

$parts = explode('_', $month_full);
if (count($parts) < 3) {
	echo json_encode(["data" => [], "warehouse" => []]);
	exit;
}

$year = $parts[0];
$month = $parts[1];
$day = $parts[2];
$query = "SELECT * FROM optimised_table_leg1 WHERE month='$month' AND year='$year' AND day='$day'";
$result = mysqli_query($con, $query);
$numrow = mysqli_num_rows($result);
$id = "";
if ($numrow > 0) {
	$row = mysqli_fetch_assoc($result);
	$id = $row['id'];
}

$tablename = "optimiseddata_leg1_" . $id;

$stmt_tbl = mysqli_prepare($con, "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
mysqli_stmt_bind_param($stmt_tbl, "s", $tablename);
mysqli_stmt_execute($stmt_tbl);
$result_tbl = mysqli_stmt_get_result($stmt_tbl);
$data = null;
if ($result_tbl && ($tblRow = mysqli_fetch_row($result_tbl))) {
	$validTable = $tblRow[0];
	$query = "SELECT * FROM `$validTable` WHERE to_district='$district'";
	if ($reviewed == "reviewed") {
		$query = "SELECT * FROM `$validTable` WHERE approve_district='yes' AND to_district='$district'";
	} else if ($reviewed == "notreviewed") {
		$query = "SELECT * FROM `$validTable` WHERE (approve_district = '' OR approve_district IS NULL) AND to_district='$district'";
	}

	if ($approved == "approved") {
		$query = "SELECT * FROM `$validTable` WHERE approve_admin='yes' AND to_district='$district'";
	} else if ($approved == "notapproved") {
		$query = "SELECT * FROM `$validTable` WHERE (approve_admin='no' or approve_admin IS NULL) AND to_district='$district'";
	}
	if ($from_id != "") {
		$query = "SELECT * FROM `$validTable` WHERE to_district='$district' AND from_id='$from_id'";
		if ($reviewed == "reviewed") {
			$query = "SELECT * FROM `$validTable` WHERE approve_district='yes' AND to_district='$district' AND from_id='$from_id'";
		} else if ($reviewed == "notreviewed") {
			$query = "SELECT * FROM `$validTable` WHERE (approve_district = '' OR approve_district IS NULL) AND to_district='$district' AND from_id='$from_id'";
		}

		if ($approved == "approved") {
			$query = "SELECT * FROM `$validTable` WHERE approve_admin='yes' AND to_district='$district' AND from_id='$from_id'";
		} else if ($approved == "notapproved") {
			$query = "SELECT * FROM `$validTable` WHERE (approve_admin='no' or approve_admin IS NULL) AND to_district='$district' AND from_id='$from_id'";
		}
	}
	if ($to_id != "") {
		$query = "SELECT * FROM `$validTable` WHERE to_district='$district' AND to_id='$to_id'";
		if ($reviewed == "reviewed") {
			$query = "SELECT * FROM `$validTable` WHERE approve_district='yes' AND to_district='$district' AND to_id='$to_id'";
		} else if ($reviewed == "notreviewed") {
			$query = "SELECT * FROM `$validTable` WHERE (approve_district = '' OR approve_district IS NULL) AND to_district='$district' AND to_id='$to_id'";
		}

		if ($approved == "approved") {
			$query = "SELECT * FROM `$validTable` WHERE approve_admin='yes' AND to_district='$district' AND to_id='$to_id'";
		} else if ($approved == "notapproved") {
			$query = "SELECT * FROM `$validTable` WHERE (approve_admin='no' or approve_admin IS NULL) AND to_district='$district' AND to_id='$to_id'";
		}
	}
	if ($to_id != "" and $from_id != "") {
		$query = "SELECT * FROM `$validTable` WHERE to_district='$district' AND to_id='$to_id' AND from_id='$from_id'";
		if ($reviewed == "reviewed") {
			$query = "SELECT * FROM `$validTable` WHERE approve_district='yes' AND to_district='$district' AND to_id='$to_id' AND from_id='$from_id'";
		} else if ($reviewed == "notreviewed") {
			$query = "SELECT * FROM `$validTable` WHERE (approve_district = '' OR approve_district IS NULL) AND to_district='$district' AND to_id='$to_id' AND from_id='$from_id'";
		}

		if ($approved == "approved") {
			$query = "SELECT * FROM `$validTable` WHERE approve_admin='yes' AND to_district='$district' AND to_id='$to_id' AND from_id='$from_id'";
		} else if ($approved == "notapproved") {
			$query = "SELECT * FROM `$validTable` WHERE (approve_admin='no' or approve_admin IS NULL) AND to_district='$district' AND to_id='$to_id' AND from_id='$from_id' ";
		}
	}
	$stmt_q = mysqli_prepare($con, $query);
	if ($stmt_q) {
		$qCount = substr_count($query, '?');
		if ($qCount === 1) {
			mysqli_stmt_bind_param($stmt_q, "s", $district);
		} elseif ($qCount === 2) {
			if ($to_id !== "" && $from_id === "") {
				mysqli_stmt_bind_param($stmt_q, "ss", $district, $to_id);
			} else {
				mysqli_stmt_bind_param($stmt_q, "ss", $district, $from_id);
			}
		} elseif ($qCount === 3) {
			mysqli_stmt_bind_param($stmt_q, "sss", $district, $to_id, $from_id);
		}
		mysqli_stmt_execute($stmt_q);
		$result = mysqli_stmt_get_result($stmt_q);
	} else {
		$result = false;
	}
	while ($result && ($row = mysqli_fetch_assoc($result))) {
		$from_id_val = $row['from_id'];
		$from_type = strtolower($row['from']);
		if ($from_type == 'pc') {
			$q1 = "SELECT Agency_Name FROM pc1 WHERE PC_ID='$from_id_val'";
			$r1 = mysqli_query($con, $q1);
			if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['Agency_Name'])) {
				$row['from_revenue_district'] = $row1['Agency_Name'];
			} else {
				// Fallback to older pc table
				$q1_fallback = "SELECT PC_District FROM pc WHERE PC_ID='$from_id_val'";
				$r1_fallback = mysqli_query($con, $q1_fallback);
				if ($r1_fallback && ($row1_fallback = mysqli_fetch_assoc($r1_fallback))) {
					$row['from_revenue_district'] = $row1_fallback['PC_District'];
				} else {
					$row['from_revenue_district'] = "";
				}
			}
		} else if ($from_type == 'warehouse' || $from_type == 'depot') {
			$q1 = "SELECT agency_name FROM warehouse WHERE id='$from_id_val'";
			$r1 = mysqli_query($con, $q1);
			if ($r1 && ($row1 = mysqli_fetch_assoc($r1))) {
				$row['from_revenue_district'] = $row1['agency_name'];
			} else {
				$row['from_revenue_district'] = "";
			}
		} else {
			$row['from_revenue_district'] = "";
		}

		$to_id_val = $row['to_id'];
		$to_type = strtolower($row['to']);
		if ($to_type == 'warehouse' || $to_type == 'depot' || $to_type == 'mill') {
			// Even if the script outputs 'mill', we treat it as warehouse for Wheat
			$q2 = "SELECT agency_name FROM warehouse WHERE id='$to_id_val'";
			$r2 = mysqli_query($con, $q2);
			if ($r2 && ($row2 = mysqli_fetch_assoc($r2))) {
				$row['to_revenue_district'] = $row2['agency_name'];
			} else {
				$row['to_revenue_district'] = "";
			}
		} else {
			$row['to_revenue_district'] = "";
		}

		$data[] = $row;
	}

	$query_warehouse = "SELECT id from warehouse WHERE active='1'";
	$result_warehouse = mysqli_query($con, $query_warehouse);
	while ($row_warehouse = mysqli_fetch_assoc($result_warehouse)) {
		$warehouse[] = $row_warehouse;
	}
	$resultarray = [];
	if ($data == null) {
		$data = array();
	}
	$resultarray["data"] = $data;
	$resultarray["warehouse"] = $warehouse;

	echo json_encode($resultarray);
} else {
	$resultarray = [];
	$resultarray["data"] = array();
	$resultarray["warehouse"] = array();
	echo json_encode($resultarray);
}
?>