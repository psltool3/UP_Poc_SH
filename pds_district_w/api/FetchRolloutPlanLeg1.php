<?php
require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');
require('../structures/Login.php');

if(!SessionCheck()){
	return;
}

$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
$result = mysqli_query($con,$query);
$response = array();
$id = "";
$rolled_out = "0";
while($row = mysqli_fetch_array($result))
{
	$id = $row["id"];
	$rolled_out = isset($row["rolled_out"]) ? $row["rolled_out"] : "0";
}

if ($rolled_out != '1' || empty($id)) {
	$resultarray = array("data" => array(), "implemented" => 0, "notimplemented" => 0);
	echo json_encode($resultarray);
	return;
}

$tablename = "optimiseddata_leg1_".$id;
$district = $_SESSION['district_district'];

$status = $_POST['status'];
$data = array();
$stmt_tbl = mysqli_prepare($con, "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
mysqli_stmt_bind_param($stmt_tbl, "s", $tablename);
mysqli_stmt_execute($stmt_tbl);
$result_tbl = mysqli_stmt_get_result($stmt_tbl);
if ($result_tbl && ($tblRow = mysqli_fetch_row($result_tbl))) {
	$validTable = $tblRow[0];
	$base_filter = "to_district='$district' AND ((approve_admin='yes' AND approve_district='yes') OR (approve_admin='no' AND approve_district='no') OR (approve_admin='no'))";

	$query_implemented = "SELECT * FROM ".$tablename." WHERE ".$base_filter." AND status='implemented'";
	$result_implemented = mysqli_query($con,$query_implemented);
	$count_implemented = mysqli_num_rows($result_implemented);
	
	$query_notimplemented = "SELECT * FROM ".$tablename." WHERE ".$base_filter." AND (status IS NULL OR status='' OR status!='implemented')";
	$result_notimplemented = mysqli_query($con,$query_notimplemented);
	$count_notimplemented = mysqli_num_rows($result_notimplemented);
	
	$query = "SELECT * FROM ".$tablename." WHERE ".$base_filter;
	if($status=="implemented"){
		$query = "SELECT * FROM ".$tablename." WHERE ".$base_filter." AND status='implemented'";
	}
	else if($status=="not implemented"){
		$query = "SELECT * FROM ".$tablename." WHERE ".$base_filter." AND (status IS NULL OR status='' OR status!='implemented')";
	}
	
	$result = mysqli_query($con,$query);
	while($row = mysqli_fetch_assoc($result))
	{
		if($row['new_id_admin']!=null or $row['new_id_admin']!=""){
			$id = $row['new_id_admin'];
			$query_warehouse = "SELECT latitude,longitude,district FROM warehouse WHERE id='$id'";
			$result_warehouse = mysqli_query($con,$query_warehouse);
			$numrows_warehouse = mysqli_num_rows($result_warehouse);
			if($numrows_warehouse!=0){
				$row_warehouse = mysqli_fetch_assoc($result_warehouse);
				$row["from_lat"] = $row_warehouse['latitude'];
				$row["from_long"] = $row_warehouse['longitude'];
				$row["from_district"] = $row_warehouse['district'];
			}
			$row["from_id"] = $row['new_id_admin'];
			$row["from_name"] = $row['new_name_admin'];
			$row["distance"] = $row['new_distance_admin'];
		}
		else if(($row['new_id_district']!=null or $row['new_id_district']!="") and $row['approve_admin']=="yes"){
			$id = $row['new_id_district'];
			$query_warehouse = "SELECT latitude,longitude,district FROM warehouse WHERE id='$id'";
			$result_warehouse = mysqli_query($con,$query_warehouse);
			$numrows_warehouse = mysqli_num_rows($result_warehouse);
			if($numrows_warehouse!=0){
				$row_warehouse = mysqli_fetch_assoc($result_warehouse);
				$row["from_lat"] = $row_warehouse['latitude'];
				$row["from_long"] = $row_warehouse['longitude'];
				$row["from_district"] = $row_warehouse['district'];
			}
			$row["from_id"] = $row['new_id_district'];
			$row["from_name"] = $row['new_name_district'];
			$row["distance"] = $row['new_distance_district'];
		}
		$row["from"] = (strtolower($row["from"]) == "depot" || strtolower($row["from"]) == "mill") ? "Mill" : $row["from"];
		$row["to"] = (strtolower($row["to"]) == "fps" || strtolower($row["to"]) == "warehouse") ? "Warehouse" : $row["to"];
		$row["commodity"] = "Wheat";
		$data[] = $row;			
	}
	$resultarray["data"] = $data;
	$resultarray["implemented"] = $count_implemented;
	$resultarray["notimplemented"] = $count_notimplemented;
	echo json_encode($resultarray);
} else {
	$resultarray = [];
	$resultarray["data"] = array();
	echo json_encode($resultarray);
}
?>
