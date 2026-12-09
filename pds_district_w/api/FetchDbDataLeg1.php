<?php
$data = array();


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
$rolled_out = "0";
while($result && ($row = mysqli_fetch_array($result)))
{
	$id = $row["id"];
	$rolled_out = isset($row["rolled_out"]) ? $row["rolled_out"] : "0";
}

if ($rolled_out != '1' || empty($id)) {
	$resultarray = array("data" => array());
	echo json_encode($resultarray);
	return;
}

$tablename = "optimiseddata_leg1_".$id;

$district = $_SESSION['district_district'];
$reviewed = "";
$approved = "";
$from_id = "";
$to_id = "";

if(isset($_POST['fromid'])){
	$from_id = $_POST['fromid'];
}

if(isset($_POST['toid'])){
	$to_id = $_POST['toid'];
}

if(isset($_POST['approved'])){
	$approved = $_POST['approved'];
}

if(isset($_POST['reviewed'])){
	$reviewed = $_POST['reviewed'];
}



$validMain = null;
$tblRes = mysqli_query($con, "SHOW TABLES");
if ($tblRes) {
    while ($tblRow = mysqli_fetch_row($tblRes)) {
        if ($tblRow[0] === $tablename) { $validMain = $tblRow[0]; break; }
    }
}
$result = false;
if ($validMain !== null) {
    $query = "SELECT * FROM `" . $validMain . "` WHERE to_district = ?";
    $params = array($district);
    $types = "s";
    if ($from_id != "") {
        $query .= " AND from_id = ?";
        $params[] = $from_id;
        $types .= "s";
    }
    if ($to_id != "") {
        $query .= " AND to_id = ?";
        $params[] = $to_id;
        $types .= "s";
    }
    if ($approved == "approved") {
        $query .= " AND approve_admin='yes'";
    } else if ($approved == "notapproved") {
        $query .= " AND (approve_admin='no' OR approve_admin IS NULL)";
    } else if ($reviewed == "reviewed") {
        $query .= " AND approve_district='yes'";
    } else if ($reviewed == "notreviewed") {
        $query .= " AND (approve_district = '' OR approve_district IS NULL)";
    }
    $stmt = mysqli_prepare($con, $query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }
}
while($result && ($row = mysqli_fetch_array($result)))
{
	if (strtolower($row["to"]) == "depot") {
        $row["to"] = "Warehouse";
    }
	$data[] = $row;
}

$resultarray = [];
if($data==null){
	$data = array();
}
$resultarray["data"] = $data;
//$resultarray["warehouse"] = $warehouse;
echo json_encode($resultarray);

?>
