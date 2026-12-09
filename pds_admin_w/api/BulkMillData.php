<?php
require('../util/Connection.php');
require('../structures/Mill.php');
require('../util/SessionFunction.php');
if (!SessionCheck()) { http_response_code(403); exit('Unauthorized access.'); }
require('../structures/Login.php');
require('../util/Logger.php');
require('../util/Security.php');
require('../util/Encryption.php');
$nonceValue = 'nonce_value';
ini_set('max_execution_time', 3000);
require('Header.php');

$mapData = [
	"District" => "district",
	"Name of Mill" => "name",
	"Mill ID" => "id",
	"Latitude" => "latitude",
	"Longitude" => "longitude",

	"Milling Process" => "milling_capacity",
	"Active/Not-Active" => "active"
];

// Reverse mapping
$reverseMapData = array_flip($mapData);

$person = new Login;
$person->setUsername($_POST["username"]);
$Encryption = new Encryption();
$person->setPassword($Encryption->decrypt($_POST["password"], $nonceValue));

if ($_SESSION['user'] != $person->getUsername()) {
	echo "User is logged in with different username and password";
	return;
}

$loginUser = $person->getUsername();
$row = null;
$stmtLogin = mysqli_prepare($con, "SELECT * FROM login WHERE username=?");
if ($stmtLogin) {
	mysqli_stmt_bind_param($stmtLogin, "s", $loginUser);
	mysqli_stmt_execute($stmtLogin);
	$result = mysqli_stmt_get_result($stmtLogin);
	if ($result) {
		$row = mysqli_fetch_assoc($result);
	}
	mysqli_stmt_close($stmtLogin);
}

$dbHashedPassword = $row['password'];
if (password_verify($person->getPassword(), $dbHashedPassword)) {
	$districts = [];
	$query = "SELECT name FROM districts WHERE 1";
	$result = mysqli_query($con, $query);
	$numrows = mysqli_num_rows($result);
	if ($numrows > 0) {
		while ($row = mysqli_fetch_assoc($result)) {
			array_push($districts, $row["name"]);
		}
	}

	function formatName($name)
	{
		$name = preg_replace('/[^a-zA-Z0-9_ ]/', '', $name);
		$name = ucwords(strtolower($name));
		return trim($name);
	}

	function isValidCoordinate($value, $coordinateType)
	{
		// Check if the value is a number and not a string
		if (!is_numeric($value)) {
			return false;
		}

		// Convert the value to a float
		$coordinate = floatval($value);

		// Check if it's latitude or longitude and validate within the range
		switch ($coordinateType) {
			case 'latitude':
				return ($coordinate >= -90 && $coordinate <= 90);
			case 'longitude':
				return ($coordinate >= -180 && $coordinate <= 180);
			default:
				return false;
		}
	}

	function isStringNumber($stringValue)
	{
		//return is_numeric($stringValue);
		return true; // Relaxed validation as these might not be purely numeric or need strict number check for now
	}

	$redirect = 1;

	try {
		$fileName = $_FILES["file"]["tmp_name"];
		if ($_FILES["file"]["size"] > 0) {
			$file = fopen($fileName, "r");
			$i = 0;
			$district = -1;
			$name = -1;
			$id = -2;
			$latitude = -5;
			$longitude = -6;

			$milling_capacity = -11;
			$active = -10;
			while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
				if ($i > 0) {
					if ($district < 0 or $name < 0 or $id < 0 or $latitude < 0 or $longitude < 0 or $milling_capacity < 0 or $active < 0) {
						echo "Error : You have modified Template Header, please check";
						exit();
					}
					if (!isValidCoordinate($column[$latitude], 'latitude') or !isValidCoordinate($column[$longitude], 'longitude')) {
						echo "Error : Check Latitude and Longitude Value Latitude: " . $column[$latitude] . " Longitude: " . $column[$longitude];
						echo "</br>";
						$redirect = 0;
					}

					if (!in_array($column[$district], $districts)) {
						echo "Error : Check District Name: " . $column[$district];
						echo "</br>";
						$redirect = 0;
					}
					if (!is_numeric($column[$latitude]) || $column[$latitude] >= 40) {
						echo "Error : Latitude must be less than 40. Given: " . $column[$latitude];
						echo "</br>";
						$redirect = 0;
					}

					// Longitude check (must be more than 65)
					if (!is_numeric($column[$longitude]) || $column[$longitude] <= 65) {
						echo "Error : Longitude must be more than 65. Given: " . $column[$longitude];
						echo "</br>";
						$redirect = 0;
					}
					if (
						!isset($column[$id]) ||
						!preg_match('/^[A-Za-z0-9]+$/', $column[$id])
					) {
						echo "Error: Mill ID should not contain spaces or any special characters: " . ($column[$id] ?? 'Missing');
						echo "<br>";
						$redirect = 0;
					}

					if (
						!isset($column[$name]) ||
						!preg_match('/^[a-zA-Z0-9_\-\s\/,\.\\&\(\)]+$/', $column[$name])
					) {
						echo "Error : Mill Name should only contain letters, numbers, underscores, hyphens, spaces, forward slashes, commas, periods, backslashes, ampersands, and brackets. Given: " . ($column[$name] ?? 'Missing');
						echo "<br>";
						$redirect = 0;
					}




					if (!is_numeric($column[$milling_capacity])) {
						echo "Error : Milling Capacity must be numeric. Given: " . $column[$milling_capacity];
						echo "</br>";
						$redirect = 0;
					}


					if (!($column[$active] == 0 || $column[$active] == 1)) {
						echo "Error : Check value of active/inactive column: " . $column[$active];
						echo "</br>";
						$redirect = 0;
					}
				} else {
					$column[0] = preg_replace('/^\xEF\xBB\xBF/', '', $column[0]);
					for ($j = 0; $j < count($column); $j++) {
						switch (trim($column[$j])) {
							case $reverseMapData["district"]:
								$district = $j;
								break;
							case $reverseMapData["latitude"]:
								$latitude = $j;
								break;
							case $reverseMapData["longitude"]:
								$longitude = $j;
								break;
							case $reverseMapData["name"]:
								$name = $j;
								break;
							case $reverseMapData["id"]:
								$id = $j;
								break;

							case $reverseMapData["milling_capacity"]:
								$milling_capacity = $j;
								break;

							case $reverseMapData["active"]:
								$active = $j;
								break;
						}
					}
				}
				$i = $i + 1;
			}
		}
	} catch (Exception $e) {
		echo "Error : Error Please check data in  .csv file";
		exit();
	}

	if ($redirect == 0) {
		exit();
	}

	try {
		//if (isset($_POST["submit"])){
		$fileName = $_FILES["file"]["tmp_name"];
		if ($_FILES["file"]["size"] > 0) {

			$file = fopen($fileName, "r");
			$i = 0;
			$district = -1;
			$name = -1;
			$id = -2;
			$latitude = -5;
			$longitude = -6;

			$milling_capacity = -11;
			$active = -10;
			while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
				if ($i > 0) {
					if ($district < 0 or $name < 0 or $id < 0 or $latitude < 0 or $longitude < 0 or $milling_capacity < 0 or $active < 0) {
						echo "Error : You have modified Template Header, please check";
						exit();
					}
					$Mill = new Mill;
					$uniqueid = uniqid("MILL_", );
					$Mill->setUniqueid(substr($uniqueid, 0, 15));
					$Mill->setDistrict(ucwords(strtolower($column[$district])));
					$Mill->setLatitude($column[$latitude]);
					$Mill->setLongitude($column[$longitude]);
					$Mill->setName($column[$name]);
					$Mill->setId($column[$id]);

					$Mill->setMillingCapacity($column[$milling_capacity]);

					$Mill->setActive($column[$active]);
					while (true) {
						$checkUid = $Mill->getUniqueid();
						$numrows = 0;
						$stmtCheck = mysqli_prepare($con, "SELECT 1 FROM mill WHERE uniqueid=?");
						if ($stmtCheck) {
							mysqli_stmt_bind_param($stmtCheck, "s", $checkUid);
							mysqli_stmt_execute($stmtCheck);
							$query_result = mysqli_stmt_get_result($stmtCheck);
							if ($query_result) {
								$numrows = mysqli_num_rows($query_result);
							}
							mysqli_stmt_close($stmtCheck);
						}
						if ($numrows == 0) {
							break;
						} else {
							$uniqueid = uniqid("MILL_", );
							$Mill->setUniqueid(substr($uniqueid, 0, 15));
						}
					}
					$numrows_insert = 0;
					$checkId = $Mill->getId();
					$stmtInsertCheck = mysqli_prepare($con, "SELECT 1 FROM mill WHERE LOWER(id)=LOWER(?)");
					if ($stmtInsertCheck) {
						mysqli_stmt_bind_param($stmtInsertCheck, "s", $checkId);
						mysqli_stmt_execute($stmtInsertCheck);
						$query_insert_result = mysqli_stmt_get_result($stmtInsertCheck);
						if ($query_insert_result) {
							$numrows_insert = mysqli_num_rows($query_insert_result);
						}
						mysqli_stmt_close($stmtInsertCheck);
					}
					if ($numrows_insert == 0) {
						writeLog("User ->" . " Mill Added -> " . $_SESSION['user'] . "| " . $Mill->getName());
						$mDistrict = $Mill->getDistrict();
						$mName = $Mill->getName();
						$mId = $Mill->getId();
						$mLat = $Mill->getLatitude();
						$mLon = $Mill->getLongitude();
						$mCap = $Mill->getMillingCapacity();
						$mUid = $Mill->getUniqueid();
						$mActive = $Mill->getActive();
						$stmtAdd = mysqli_prepare($con, "INSERT INTO mill (district, name, id, latitude, longitude, milling_capacity, uniqueid, active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
						if ($stmtAdd) {
							mysqli_stmt_bind_param($stmtAdd, "ssssssss", $mDistrict, $mName, $mId, $mLat, $mLon, $mCap, $mUid, $mActive);
							mysqli_stmt_execute($stmtAdd);
							mysqli_stmt_close($stmtAdd);
						}
					} else {
						echo "Error : Mill with id " . htmlspecialchars((string)$Mill->getId(), ENT_QUOTES, 'UTF-8') . " Already Exist</br>";
						$redirect = 2;
					}
				} else {
					$column[0] = preg_replace('/^\xEF\xBB\xBF/', '', $column[0]);
					for ($j = 0; $j < count($column); $j++) {
						switch (trim($column[$j])) {
							case $reverseMapData["district"]:
								$district = $j;
								break;
							case $reverseMapData["latitude"]:
								$latitude = $j;
								break;
							case $reverseMapData["longitude"]:
								$longitude = $j;
								break;
							case $reverseMapData["name"]:
								$name = $j;
								break;
							case $reverseMapData["id"]:
								$id = $j;
								break;

							case $reverseMapData["milling_capacity"]:
								$milling_capacity = $j;
								break;

							case $reverseMapData["active"]:
								$active = $j;
								break;
						}
					}
				}
				$i = $i + 1;
			}
			if ($redirect == 1) {
				echo "<script>window.location.href = '../Mill.php';</script>";
			}
		}
		//}
		//else{
		//echo "Error Please Select .csv file";
		//}
	} catch (Exception $e) {
		echo "Error : Please check data in  .csv file";
	}
} else {
	echo "Error : Password or Username is incorrect";
}
?>
<?php require('Fullui.php'); ?>
