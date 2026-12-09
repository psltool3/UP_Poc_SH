<?php

require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../util/Logger.php');

if(!SessionCheck()){
	return;
}

require('Header.php');

$id = $_POST["uid"];

$row = null;
$stmtSel = mysqli_prepare($con, "SELECT * FROM pc1 WHERE uniqueid=?");
if ($stmtSel) {
	mysqli_stmt_bind_param($stmtSel, "s", $id);
	mysqli_stmt_execute($stmtSel);
	$result = mysqli_stmt_get_result($stmtSel);
	if ($result && mysqli_num_rows($result) > 0) {
		$row = mysqli_fetch_assoc($result);
	}
	mysqli_stmt_close($stmtSel);
}

if ($row) {
	$status = $row['active'];
	$pcname = $row['PC_Name'];
	if($status==0){
				writeLog("User ->" ." PC Active -> ". $_SESSION['district_user'] . "| " . $pcname);
		$stmtUpd = mysqli_prepare($con, "UPDATE pc1 SET active='1' WHERE uniqueid=?");
		if ($stmtUpd) {
			mysqli_stmt_bind_param($stmtUpd, "s", $id);
			mysqli_stmt_execute($stmtUpd);
			mysqli_stmt_close($stmtUpd);
		}
	}
	else{
				writeLog("User ->" ." PC InActive -> ". $_SESSION['district_user'] . "| " . $pcname);
		$stmtUpd = mysqli_prepare($con, "UPDATE pc1 SET active='0' WHERE uniqueid=?");
		if ($stmtUpd) {
			mysqli_stmt_bind_param($stmtUpd, "s", $id);
			mysqli_stmt_execute($stmtUpd);
			mysqli_stmt_close($stmtUpd);
		}
	}
}


mysqli_close($con);
echo "<script>window.location.href = '../PC.php';</script>";

?>
<?php require('Fullui.php');  ?>
