<?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
require('../util/Logger.php');

if(!SessionCheck()){
	return;
}

require('Header.php');

foreach ($_POST as $key => $value) {
    // Check if the parameter starts with 'cost_' and is not empty
    if (substr($key, 0, 5) === 'cost_' && ($value !== '' && $value !== null)) {
        // Extract the ID from the parameter name
        $id = substr($key, 5);
		$value_temp = $value;
		$user_id = ''; $user_id1 = '';
		$stmtLog = mysqli_prepare($con, "SELECT year, month FROM optimised_table_leg1 WHERE id=?");
		if ($stmtLog) {
			mysqli_stmt_bind_param($stmtLog, "s", $id);
			mysqli_stmt_execute($stmtLog);
			$log_result = mysqli_stmt_get_result($stmtLog);
			if ($log_result && ($row = $log_result->fetch_assoc())) {
				$user_id = $row['year'];
				$user_id1 = $row['month'];
			}
			mysqli_stmt_close($stmtLog);
		}
		$value = filter_var($value, FILTER_VALIDATE_FLOAT);
        if ($value === false) {
            // If $value is not a float, try casting it to int
            $value = filter_var($value, FILTER_VALIDATE_INT);
        }

        // If $value is not a valid float or int, or if it is less than zero, skip/error
        if ($value === false || $value < 0) {
            echo "Error : Invalid value: $value_temp<br>";
			return;
        }
		else{
			// Update the optimised table where id equals the extracted ID
			$filteredPost = $_POST;
			unset($filteredPost['username'], $filteredPost['password']);
			writeLog("User ->" ." Cost for leg2 Added ->". $_SESSION['user'] . "| Requested JSON -> " . json_encode($filteredPost). " | " . $user_id." | " . $user_id1);
			
			$stmtUpd = mysqli_prepare($con, "UPDATE optimised_table_leg1 SET cost = ? WHERE id = ?");
			$ok = false;
			if ($stmtUpd) {
				$valStr = (string)$value;
				mysqli_stmt_bind_param($stmtUpd, "ss", $valStr, $id);
				$ok = mysqli_stmt_execute($stmtUpd);
				mysqli_stmt_close($stmtUpd);
			}
			if ($ok) {
				
			} else {
				echo "Error : updating record: " . $con->error;
				return;
			}
		}
    }
	echo "<script>window.location.href = '../PerformaLeg1.php';</script>";
}
?>

<?php require('Fullui.php');  ?>