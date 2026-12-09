<?php

function SessionCheck(){
	require('Connection.php');
	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}

	if(isset($_SESSION['district_user']) && isset($_SESSION['district_token']) && isset($_SESSION['district_district'])){
		$user = $_SESSION['district_user'];
		$token = $_SESSION['district_token'];
		$sessionDistrict = $_SESSION['district_district'];
		$row = null;
		$stmt = mysqli_prepare($con, "SELECT role, verified FROM login WHERE username=? AND token=?");
		if ($stmt) {
			mysqli_stmt_bind_param($stmt, "ss", $user, $token);
			mysqli_stmt_execute($stmt);
			$result = mysqli_stmt_get_result($stmt);
			if ($result) {
				$row = mysqli_fetch_assoc($result);
			}
			mysqli_stmt_close($stmt);
		}
		if (!$row || empty($row['role']) || $row['role'] === 'admin' || $row['role'] === 'dfpd' || $row['role'] !== $sessionDistrict || (isset($row['verified']) && (int)$row['verified'] === 0)) {
			return false;
		}
		$currentLoginTime = date("Y-m-d H:i:s");
		$stmtUpd = mysqli_prepare($con, "UPDATE login SET lastlogin=? WHERE username=?");
		if ($stmtUpd) {
			mysqli_stmt_bind_param($stmtUpd, "ss", $currentLoginTime, $user);
			mysqli_stmt_execute($stmtUpd);
			mysqli_stmt_close($stmtUpd);
		}
		return true;
	}
	else{
		return false;
	}
}

?>
