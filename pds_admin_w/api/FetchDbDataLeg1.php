<?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');

if(!SessionCheck()){
	return;
}

$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
$result = mysqli_query($con,$query);
$response = array();
$id = "";
while($row = mysqli_fetch_array($result))
{
	$id = $row["id"];
}


$tablename = "optimiseddata_leg1_".$id;
$reviewed = "";
$approved = "";
$fromid = "";
$toid = "";

if(isset($_POST['approved'])){
	$approved = $_POST['approved'];
}

if(isset($_POST['reviewed'])){
	$reviewed = $_POST['reviewed'];
}


$district = "";
if(isset($_POST['district'])){
	$district = $_POST['district'];
}

$validTables = array();
$tblRes = mysqli_query($con, "SHOW TABLES");
if ($tblRes) {
    while ($tblRow = mysqli_fetch_row($tblRes)) { $validTables[] = $tblRow[0]; }
}
$validMain = in_array($tablename, $validTables, true) ? $tablename : null;
$whTarget = "warehouse_leg1_" . $id;
$validWh = in_array($whTarget, $validTables, true) ? $whTarget : null;

$data = array();
$warehouse = array();
if ($validMain !== null) {
    $query = "SELECT * FROM `" . $validMain . "` WHERE 1";
    $params = array();
    $types = "";
    if ($district != "" && $district != "all") {
        $query .= " AND to_district = ?";
        $params[] = $district;
        $types .= "s";
    }
    if (isset(<?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');

if(!SessionCheck()){
	return;
}

$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
$result = mysqli_query($con,$query);
$response = array();
$id = "";
while($row = mysqli_fetch_array($result))
{
	$id = $row["id"];
}


$tablename = "optimiseddata_leg1_".$id;
$reviewed = "";
$approved = "";
$fromid = "";
$toid = "";

if(isset($_POST['approved'])){
	$approved = $_POST['approved'];
}

if(isset($_POST['reviewed'])){
	$reviewed = $_POST['reviewed'];
}


$district = "";
if(isset($_POST['district'])){
	$district = $_POST['district'];
}

$query = "SELECT * FROM " . $tablename . " WHERE 1";

if ($district != "" && $district != "all") {
    $query .= " AND to_district = '$district'";
}

if (isset($_POST['fromid']) && !empty($_POST['fromid'])) {
    $fromid = $_POST['fromid'];
    $query .= " AND from_id = '$fromid'";
}

if (isset($_POST['toid']) && !empty($_POST['toid'])) {
    $toid = $_POST['toid'];
    $query .= " AND to_id = '$toid'";
}

if ($reviewed == "reviewed") {
    $query .= " AND approve_district='yes'";
} else if ($reviewed == "notreviewed") {
    $query .= " AND (approve_district = '' OR approve_district IS NULL)";
}

if ($approved == "approved") {
    $query .= " AND approve_admin='yes'";
} else if ($approved == "notapproved") {
    $query .= " AND (approve_admin='no' OR approve_admin IS NULL)";
}

$result = mysqli_query($con,$query);
while($row = mysqli_fetch_assoc($result))
{
	$row["to"] = (strtolower($row["to"]) == "depot") ? "Warehouse" : $row["to"];
	
	$from_id_val = $row['from_id'];
	$from_type = strtolower($row['from']);
	if ($from_type == 'pc') {
		$q1 = "SELECT Agency_Name FROM pc1 WHERE PC_ID='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['Agency_Name'])) {
			$row['from_revenue_district'] = $row1['Agency_Name'];
		} else {
			$q1_fallback = "SELECT PC_District FROM pc WHERE PC_ID='$from_id_val'";
			$r1_fallback = mysqli_query($con, $q1_fallback);
			if ($r1_fallback && ($row1_fallback = mysqli_fetch_assoc($r1_fallback))) {
				$row['from_revenue_district'] = $row1_fallback['PC_District'];
			}
		}
	} else if ($from_type == 'warehouse' || $from_type == 'depot') {
		$q1 = "SELECT agency_name FROM warehouse WHERE id='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['agency_name'])) {
			$row['from_revenue_district'] = $row1['agency_name'];
		}
	}

	$to_id_val = $row['to_id'];
	$to_type = strtolower($row['to']);
	if ($to_type == 'warehouse' || $to_type == 'depot') {
		$q2 = "SELECT agency_name FROM warehouse WHERE id='$to_id_val'";
		$r2 = mysqli_query($con, $q2);
		if ($r2 && ($row2 = mysqli_fetch_assoc($r2)) && !empty($row2['agency_name'])) {
			$row['to_revenue_district'] = $row2['agency_name'];
		}
	}
	
	$data[] = $row;
}

$query_warehouse = "SELECT * from warehouse_leg1_".$id." WHERE 1";
$result_warehouse = mysqli_query($con,$query_warehouse);
while($result_warehouse && ($row_warehouse = mysqli_fetch_assoc($result_warehouse))){
	$warehouse[] = $row_warehouse;
}
$resultarray = [];
if($data==null){
	$data = array();
}
$resultarray["data"] = $data;
$resultarray["warehouse"] = $warehouse;
echo json_encode($resultarray);

?>POST['fromid']) && !empty(<?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');

if(!SessionCheck()){
	return;
}

$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
$result = mysqli_query($con,$query);
$response = array();
$id = "";
while($row = mysqli_fetch_array($result))
{
	$id = $row["id"];
}


$tablename = "optimiseddata_leg1_".$id;
$reviewed = "";
$approved = "";
$fromid = "";
$toid = "";

if(isset($_POST['approved'])){
	$approved = $_POST['approved'];
}

if(isset($_POST['reviewed'])){
	$reviewed = $_POST['reviewed'];
}


$district = "";
if(isset($_POST['district'])){
	$district = $_POST['district'];
}

$query = "SELECT * FROM " . $tablename . " WHERE 1";

if ($district != "" && $district != "all") {
    $query .= " AND to_district = '$district'";
}

if (isset($_POST['fromid']) && !empty($_POST['fromid'])) {
    $fromid = $_POST['fromid'];
    $query .= " AND from_id = '$fromid'";
}

if (isset($_POST['toid']) && !empty($_POST['toid'])) {
    $toid = $_POST['toid'];
    $query .= " AND to_id = '$toid'";
}

if ($reviewed == "reviewed") {
    $query .= " AND approve_district='yes'";
} else if ($reviewed == "notreviewed") {
    $query .= " AND (approve_district = '' OR approve_district IS NULL)";
}

if ($approved == "approved") {
    $query .= " AND approve_admin='yes'";
} else if ($approved == "notapproved") {
    $query .= " AND (approve_admin='no' OR approve_admin IS NULL)";
}

$result = mysqli_query($con,$query);
while($row = mysqli_fetch_assoc($result))
{
	$row["to"] = (strtolower($row["to"]) == "depot") ? "Warehouse" : $row["to"];
	
	$from_id_val = $row['from_id'];
	$from_type = strtolower($row['from']);
	if ($from_type == 'pc') {
		$q1 = "SELECT Agency_Name FROM pc1 WHERE PC_ID='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['Agency_Name'])) {
			$row['from_revenue_district'] = $row1['Agency_Name'];
		} else {
			$q1_fallback = "SELECT PC_District FROM pc WHERE PC_ID='$from_id_val'";
			$r1_fallback = mysqli_query($con, $q1_fallback);
			if ($r1_fallback && ($row1_fallback = mysqli_fetch_assoc($r1_fallback))) {
				$row['from_revenue_district'] = $row1_fallback['PC_District'];
			}
		}
	} else if ($from_type == 'warehouse' || $from_type == 'depot') {
		$q1 = "SELECT agency_name FROM warehouse WHERE id='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['agency_name'])) {
			$row['from_revenue_district'] = $row1['agency_name'];
		}
	}

	$to_id_val = $row['to_id'];
	$to_type = strtolower($row['to']);
	if ($to_type == 'warehouse' || $to_type == 'depot') {
		$q2 = "SELECT agency_name FROM warehouse WHERE id='$to_id_val'";
		$r2 = mysqli_query($con, $q2);
		if ($r2 && ($row2 = mysqli_fetch_assoc($r2)) && !empty($row2['agency_name'])) {
			$row['to_revenue_district'] = $row2['agency_name'];
		}
	}
	
	$data[] = $row;
}

$query_warehouse = "SELECT * from warehouse_leg1_".$id." WHERE 1";
$result_warehouse = mysqli_query($con,$query_warehouse);
while($result_warehouse && ($row_warehouse = mysqli_fetch_assoc($result_warehouse))){
	$warehouse[] = $row_warehouse;
}
$resultarray = [];
if($data==null){
	$data = array();
}
$resultarray["data"] = $data;
$resultarray["warehouse"] = $warehouse;
echo json_encode($resultarray);

?>POST['fromid'])) {
        $fromid = <?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');

if(!SessionCheck()){
	return;
}

$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
$result = mysqli_query($con,$query);
$response = array();
$id = "";
while($row = mysqli_fetch_array($result))
{
	$id = $row["id"];
}


$tablename = "optimiseddata_leg1_".$id;
$reviewed = "";
$approved = "";
$fromid = "";
$toid = "";

if(isset($_POST['approved'])){
	$approved = $_POST['approved'];
}

if(isset($_POST['reviewed'])){
	$reviewed = $_POST['reviewed'];
}


$district = "";
if(isset($_POST['district'])){
	$district = $_POST['district'];
}

$query = "SELECT * FROM " . $tablename . " WHERE 1";

if ($district != "" && $district != "all") {
    $query .= " AND to_district = '$district'";
}

if (isset($_POST['fromid']) && !empty($_POST['fromid'])) {
    $fromid = $_POST['fromid'];
    $query .= " AND from_id = '$fromid'";
}

if (isset($_POST['toid']) && !empty($_POST['toid'])) {
    $toid = $_POST['toid'];
    $query .= " AND to_id = '$toid'";
}

if ($reviewed == "reviewed") {
    $query .= " AND approve_district='yes'";
} else if ($reviewed == "notreviewed") {
    $query .= " AND (approve_district = '' OR approve_district IS NULL)";
}

if ($approved == "approved") {
    $query .= " AND approve_admin='yes'";
} else if ($approved == "notapproved") {
    $query .= " AND (approve_admin='no' OR approve_admin IS NULL)";
}

$result = mysqli_query($con,$query);
while($row = mysqli_fetch_assoc($result))
{
	$row["to"] = (strtolower($row["to"]) == "depot") ? "Warehouse" : $row["to"];
	
	$from_id_val = $row['from_id'];
	$from_type = strtolower($row['from']);
	if ($from_type == 'pc') {
		$q1 = "SELECT Agency_Name FROM pc1 WHERE PC_ID='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['Agency_Name'])) {
			$row['from_revenue_district'] = $row1['Agency_Name'];
		} else {
			$q1_fallback = "SELECT PC_District FROM pc WHERE PC_ID='$from_id_val'";
			$r1_fallback = mysqli_query($con, $q1_fallback);
			if ($r1_fallback && ($row1_fallback = mysqli_fetch_assoc($r1_fallback))) {
				$row['from_revenue_district'] = $row1_fallback['PC_District'];
			}
		}
	} else if ($from_type == 'warehouse' || $from_type == 'depot') {
		$q1 = "SELECT agency_name FROM warehouse WHERE id='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['agency_name'])) {
			$row['from_revenue_district'] = $row1['agency_name'];
		}
	}

	$to_id_val = $row['to_id'];
	$to_type = strtolower($row['to']);
	if ($to_type == 'warehouse' || $to_type == 'depot') {
		$q2 = "SELECT agency_name FROM warehouse WHERE id='$to_id_val'";
		$r2 = mysqli_query($con, $q2);
		if ($r2 && ($row2 = mysqli_fetch_assoc($r2)) && !empty($row2['agency_name'])) {
			$row['to_revenue_district'] = $row2['agency_name'];
		}
	}
	
	$data[] = $row;
}

$query_warehouse = "SELECT * from warehouse_leg1_".$id." WHERE 1";
$result_warehouse = mysqli_query($con,$query_warehouse);
while($result_warehouse && ($row_warehouse = mysqli_fetch_assoc($result_warehouse))){
	$warehouse[] = $row_warehouse;
}
$resultarray = [];
if($data==null){
	$data = array();
}
$resultarray["data"] = $data;
$resultarray["warehouse"] = $warehouse;
echo json_encode($resultarray);

?>POST['fromid'];
        $query .= " AND from_id = ?";
        $params[] = $fromid;
        $types .= "s";
    }
    if (isset(<?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');

if(!SessionCheck()){
	return;
}

$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
$result = mysqli_query($con,$query);
$response = array();
$id = "";
while($row = mysqli_fetch_array($result))
{
	$id = $row["id"];
}


$tablename = "optimiseddata_leg1_".$id;
$reviewed = "";
$approved = "";
$fromid = "";
$toid = "";

if(isset($_POST['approved'])){
	$approved = $_POST['approved'];
}

if(isset($_POST['reviewed'])){
	$reviewed = $_POST['reviewed'];
}


$district = "";
if(isset($_POST['district'])){
	$district = $_POST['district'];
}

$query = "SELECT * FROM " . $tablename . " WHERE 1";

if ($district != "" && $district != "all") {
    $query .= " AND to_district = '$district'";
}

if (isset($_POST['fromid']) && !empty($_POST['fromid'])) {
    $fromid = $_POST['fromid'];
    $query .= " AND from_id = '$fromid'";
}

if (isset($_POST['toid']) && !empty($_POST['toid'])) {
    $toid = $_POST['toid'];
    $query .= " AND to_id = '$toid'";
}

if ($reviewed == "reviewed") {
    $query .= " AND approve_district='yes'";
} else if ($reviewed == "notreviewed") {
    $query .= " AND (approve_district = '' OR approve_district IS NULL)";
}

if ($approved == "approved") {
    $query .= " AND approve_admin='yes'";
} else if ($approved == "notapproved") {
    $query .= " AND (approve_admin='no' OR approve_admin IS NULL)";
}

$result = mysqli_query($con,$query);
while($row = mysqli_fetch_assoc($result))
{
	$row["to"] = (strtolower($row["to"]) == "depot") ? "Warehouse" : $row["to"];
	
	$from_id_val = $row['from_id'];
	$from_type = strtolower($row['from']);
	if ($from_type == 'pc') {
		$q1 = "SELECT Agency_Name FROM pc1 WHERE PC_ID='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['Agency_Name'])) {
			$row['from_revenue_district'] = $row1['Agency_Name'];
		} else {
			$q1_fallback = "SELECT PC_District FROM pc WHERE PC_ID='$from_id_val'";
			$r1_fallback = mysqli_query($con, $q1_fallback);
			if ($r1_fallback && ($row1_fallback = mysqli_fetch_assoc($r1_fallback))) {
				$row['from_revenue_district'] = $row1_fallback['PC_District'];
			}
		}
	} else if ($from_type == 'warehouse' || $from_type == 'depot') {
		$q1 = "SELECT agency_name FROM warehouse WHERE id='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['agency_name'])) {
			$row['from_revenue_district'] = $row1['agency_name'];
		}
	}

	$to_id_val = $row['to_id'];
	$to_type = strtolower($row['to']);
	if ($to_type == 'warehouse' || $to_type == 'depot') {
		$q2 = "SELECT agency_name FROM warehouse WHERE id='$to_id_val'";
		$r2 = mysqli_query($con, $q2);
		if ($r2 && ($row2 = mysqli_fetch_assoc($r2)) && !empty($row2['agency_name'])) {
			$row['to_revenue_district'] = $row2['agency_name'];
		}
	}
	
	$data[] = $row;
}

$query_warehouse = "SELECT * from warehouse_leg1_".$id." WHERE 1";
$result_warehouse = mysqli_query($con,$query_warehouse);
while($result_warehouse && ($row_warehouse = mysqli_fetch_assoc($result_warehouse))){
	$warehouse[] = $row_warehouse;
}
$resultarray = [];
if($data==null){
	$data = array();
}
$resultarray["data"] = $data;
$resultarray["warehouse"] = $warehouse;
echo json_encode($resultarray);

?>POST['toid']) && !empty(<?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');

if(!SessionCheck()){
	return;
}

$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
$result = mysqli_query($con,$query);
$response = array();
$id = "";
while($row = mysqli_fetch_array($result))
{
	$id = $row["id"];
}


$tablename = "optimiseddata_leg1_".$id;
$reviewed = "";
$approved = "";
$fromid = "";
$toid = "";

if(isset($_POST['approved'])){
	$approved = $_POST['approved'];
}

if(isset($_POST['reviewed'])){
	$reviewed = $_POST['reviewed'];
}


$district = "";
if(isset($_POST['district'])){
	$district = $_POST['district'];
}

$query = "SELECT * FROM " . $tablename . " WHERE 1";

if ($district != "" && $district != "all") {
    $query .= " AND to_district = '$district'";
}

if (isset($_POST['fromid']) && !empty($_POST['fromid'])) {
    $fromid = $_POST['fromid'];
    $query .= " AND from_id = '$fromid'";
}

if (isset($_POST['toid']) && !empty($_POST['toid'])) {
    $toid = $_POST['toid'];
    $query .= " AND to_id = '$toid'";
}

if ($reviewed == "reviewed") {
    $query .= " AND approve_district='yes'";
} else if ($reviewed == "notreviewed") {
    $query .= " AND (approve_district = '' OR approve_district IS NULL)";
}

if ($approved == "approved") {
    $query .= " AND approve_admin='yes'";
} else if ($approved == "notapproved") {
    $query .= " AND (approve_admin='no' OR approve_admin IS NULL)";
}

$result = mysqli_query($con,$query);
while($row = mysqli_fetch_assoc($result))
{
	$row["to"] = (strtolower($row["to"]) == "depot") ? "Warehouse" : $row["to"];
	
	$from_id_val = $row['from_id'];
	$from_type = strtolower($row['from']);
	if ($from_type == 'pc') {
		$q1 = "SELECT Agency_Name FROM pc1 WHERE PC_ID='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['Agency_Name'])) {
			$row['from_revenue_district'] = $row1['Agency_Name'];
		} else {
			$q1_fallback = "SELECT PC_District FROM pc WHERE PC_ID='$from_id_val'";
			$r1_fallback = mysqli_query($con, $q1_fallback);
			if ($r1_fallback && ($row1_fallback = mysqli_fetch_assoc($r1_fallback))) {
				$row['from_revenue_district'] = $row1_fallback['PC_District'];
			}
		}
	} else if ($from_type == 'warehouse' || $from_type == 'depot') {
		$q1 = "SELECT agency_name FROM warehouse WHERE id='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['agency_name'])) {
			$row['from_revenue_district'] = $row1['agency_name'];
		}
	}

	$to_id_val = $row['to_id'];
	$to_type = strtolower($row['to']);
	if ($to_type == 'warehouse' || $to_type == 'depot') {
		$q2 = "SELECT agency_name FROM warehouse WHERE id='$to_id_val'";
		$r2 = mysqli_query($con, $q2);
		if ($r2 && ($row2 = mysqli_fetch_assoc($r2)) && !empty($row2['agency_name'])) {
			$row['to_revenue_district'] = $row2['agency_name'];
		}
	}
	
	$data[] = $row;
}

$query_warehouse = "SELECT * from warehouse_leg1_".$id." WHERE 1";
$result_warehouse = mysqli_query($con,$query_warehouse);
while($result_warehouse && ($row_warehouse = mysqli_fetch_assoc($result_warehouse))){
	$warehouse[] = $row_warehouse;
}
$resultarray = [];
if($data==null){
	$data = array();
}
$resultarray["data"] = $data;
$resultarray["warehouse"] = $warehouse;
echo json_encode($resultarray);

?>POST['toid'])) {
        $toid = <?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');

if(!SessionCheck()){
	return;
}

$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
$result = mysqli_query($con,$query);
$response = array();
$id = "";
while($row = mysqli_fetch_array($result))
{
	$id = $row["id"];
}


$tablename = "optimiseddata_leg1_".$id;
$reviewed = "";
$approved = "";
$fromid = "";
$toid = "";

if(isset($_POST['approved'])){
	$approved = $_POST['approved'];
}

if(isset($_POST['reviewed'])){
	$reviewed = $_POST['reviewed'];
}


$district = "";
if(isset($_POST['district'])){
	$district = $_POST['district'];
}

$query = "SELECT * FROM " . $tablename . " WHERE 1";

if ($district != "" && $district != "all") {
    $query .= " AND to_district = '$district'";
}

if (isset($_POST['fromid']) && !empty($_POST['fromid'])) {
    $fromid = $_POST['fromid'];
    $query .= " AND from_id = '$fromid'";
}

if (isset($_POST['toid']) && !empty($_POST['toid'])) {
    $toid = $_POST['toid'];
    $query .= " AND to_id = '$toid'";
}

if ($reviewed == "reviewed") {
    $query .= " AND approve_district='yes'";
} else if ($reviewed == "notreviewed") {
    $query .= " AND (approve_district = '' OR approve_district IS NULL)";
}

if ($approved == "approved") {
    $query .= " AND approve_admin='yes'";
} else if ($approved == "notapproved") {
    $query .= " AND (approve_admin='no' OR approve_admin IS NULL)";
}

$result = mysqli_query($con,$query);
while($row = mysqli_fetch_assoc($result))
{
	$row["to"] = (strtolower($row["to"]) == "depot") ? "Warehouse" : $row["to"];
	
	$from_id_val = $row['from_id'];
	$from_type = strtolower($row['from']);
	if ($from_type == 'pc') {
		$q1 = "SELECT Agency_Name FROM pc1 WHERE PC_ID='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['Agency_Name'])) {
			$row['from_revenue_district'] = $row1['Agency_Name'];
		} else {
			$q1_fallback = "SELECT PC_District FROM pc WHERE PC_ID='$from_id_val'";
			$r1_fallback = mysqli_query($con, $q1_fallback);
			if ($r1_fallback && ($row1_fallback = mysqli_fetch_assoc($r1_fallback))) {
				$row['from_revenue_district'] = $row1_fallback['PC_District'];
			}
		}
	} else if ($from_type == 'warehouse' || $from_type == 'depot') {
		$q1 = "SELECT agency_name FROM warehouse WHERE id='$from_id_val'";
		$r1 = mysqli_query($con, $q1);
		if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['agency_name'])) {
			$row['from_revenue_district'] = $row1['agency_name'];
		}
	}

	$to_id_val = $row['to_id'];
	$to_type = strtolower($row['to']);
	if ($to_type == 'warehouse' || $to_type == 'depot') {
		$q2 = "SELECT agency_name FROM warehouse WHERE id='$to_id_val'";
		$r2 = mysqli_query($con, $q2);
		if ($r2 && ($row2 = mysqli_fetch_assoc($r2)) && !empty($row2['agency_name'])) {
			$row['to_revenue_district'] = $row2['agency_name'];
		}
	}
	
	$data[] = $row;
}

$query_warehouse = "SELECT * from warehouse_leg1_".$id." WHERE 1";
$result_warehouse = mysqli_query($con,$query_warehouse);
while($result_warehouse && ($row_warehouse = mysqli_fetch_assoc($result_warehouse))){
	$warehouse[] = $row_warehouse;
}
$resultarray = [];
if($data==null){
	$data = array();
}
$resultarray["data"] = $data;
$resultarray["warehouse"] = $warehouse;
echo json_encode($resultarray);

?>POST['toid'];
        $query .= " AND to_id = ?";
        $params[] = $toid;
        $types .= "s";
    }
    if ($reviewed == "reviewed") {
        $query .= " AND approve_district='yes'";
    } else if ($reviewed == "notreviewed") {
        $query .= " AND (approve_district = '' OR approve_district IS NULL)";
    }
    if ($approved == "approved") {
        $query .= " AND approve_admin='yes'";
    } else if ($approved == "notapproved") {
        $query .= " AND (approve_admin='no' OR approve_admin IS NULL)";
    }
    $stmt = mysqli_prepare($con, $query);
    if ($stmt) {
        if (!empty($params)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        while ($result && ($row = mysqli_fetch_assoc($result))) {
            $row["to"] = (strtolower($row["to"]) == "depot") ? "Warehouse" : $row["to"];
            $data[] = $row;
        }
        mysqli_stmt_close($stmt);
    }
}
if ($validWh !== null) {
    $result_warehouse = mysqli_query($con, "SELECT * FROM `" . $validWh . "` WHERE 1");
} else {
    $result_warehouse = false;
}
while($result_warehouse && ($row_warehouse = mysqli_fetch_assoc($result_warehouse))){
	$warehouse[] = $row_warehouse;
}
$resultarray = [];
if($data==null){
	$data = array();
}
$resultarray["data"] = $data;
$resultarray["warehouse"] = $warehouse;
echo json_encode($resultarray);

?>