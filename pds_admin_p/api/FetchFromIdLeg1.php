<?php
require('../util/Connection.php');
require('../structures/District.php');
require('../util/SessionFunction.php');

if(!SessionCheck()){
	return;
}

$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
$result = mysqli_query($con,$query);
$numrow = mysqli_num_rows($result);
$id = "";
if($numrow>0){
	$row = mysqli_fetch_assoc($result);
	$id = $row['id'];
}

$tablename = "optimiseddata_leg1_".$id;
$validTable = null;
if (!empty($id) && preg_match('/^[a-zA-Z0-9_]+$/', $id)) {
    $stmt_tbl = $con->prepare("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
    if ($stmt_tbl) {
        $stmt_tbl->bind_param("s", $tablename);
        $stmt_tbl->execute();
        $res_tbl = $stmt_tbl->get_result();
        if ($res_tbl && ($tblRow = $res_tbl->fetch_row())) { $validTable = $tblRow[0]; }
        $stmt_tbl->close();
    }
}
$result = $validTable ? $con->query("SELECT DISTINCT from_id from `" . $validTable . "` WHERE 1") : false;

if ($result && $result->num_rows > 0) {
    $rows = array();
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode($rows);
}
?>