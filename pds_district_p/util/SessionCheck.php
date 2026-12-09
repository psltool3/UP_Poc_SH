<?php
require('Connection.php');

$ip_address = "";

if (!empty($_SERVER['HTTP_CLIENT_IP']))   
  {
	$ip_address = $_SERVER['HTTP_CLIENT_IP'];
  }
elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))  
  {
	$ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
  }
else
  {
	$ip_address = $_SERVER['REMOTE_ADDR'];
  }

session_start();
if(isset($_SESSION['district_user'])){
	$user = $_SESSION['district_user'];
	$token = $_SESSION['district_token'];
	$numrows = 0;
	$stmtSc = mysqli_prepare($con, "SELECT 1 FROM login WHERE username=? AND token=?");
	if ($stmtSc) {
		mysqli_stmt_bind_param($stmtSc, "ss", $user, $token);
		mysqli_stmt_execute($stmtSc);
		$result = mysqli_stmt_get_result($stmtSc);
		if ($result) {
			$numrows = mysqli_num_rows($result);
		}
		mysqli_stmt_close($stmtSc);
	}
	
	if($numrows==0){
		header("Location:Login.html");
		exit();
	}
	
	$currentLoginTime = date("Y-m-d H:i:s");
	$stmtScUpd = mysqli_prepare($con, "UPDATE login SET lastlogin=? WHERE username=?");
	if ($stmtScUpd) {
		mysqli_stmt_bind_param($stmtScUpd, "ss", $currentLoginTime, $user);
		mysqli_stmt_execute($stmtScUpd);
		mysqli_stmt_close($stmtScUpd);
	}
}
else{
	header("Location:Login.html");
}

?>
