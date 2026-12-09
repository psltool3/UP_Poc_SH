<?php
require('../util/Connection.php');
require('../structures/PC.php');
require('../util/SessionFunction.php');
if (!SessionCheck()) { http_response_code(403); exit('Unauthorized access.'); }
require('../structures/Login.php');
require('../util/Logger.php');
require('../util/Security.php');
require('../util/Encryption.php');

$nonceValue = 'nonce_value';
ini_set('max_execution_time', 3000);
require('Header.php');

/* ================= HEADER MAPPING ================= */

$mapData = [
    "PC_District"           => "PC_District",
    "PC_Name"               => "PC_Name",
    "PC_ID"                 => "PC_ID",
    "Agency_Name"           => "Agency_Name",
    "PC_Latitude"           => "PC_Lat",
    "PC_Longitude"          => "PC_Long",
    "Paddy_Procurement"     => "PC_Paddy",
    "Active/Not-Active"     => "active"
];

$reverseMapData = array_flip($mapData);

/* ================= AUTH CHECK ================= */

$person = new Login();
$person->setUsername($_POST["username"]);

$Encryption = new Encryption();
$person->setPassword($Encryption->decrypt($_POST["password"], $nonceValue));

if ($_SESSION['district_user'] !== $person->getUsername()) {
    echo "User is logged in with different credentials";
    exit();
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

if (!password_verify($person->getPassword(), $row['password'])) {
    echo "Error : Password or Username is incorrect";
    exit();
}

/* ================= DISTRICT MASTER ================= */

$districts = [];
$res = mysqli_query($con, "SELECT name FROM districts");
while ($r = mysqli_fetch_assoc($res)) {
    $districts[] = $r['name'];
}

/* ================= HELPER FUNCTIONS ================= */

function isValidCoordinate($value, $type) {
    if (!is_numeric($value)) return false;
    $value = floatval($value);
    return $type === 'latitude'
        ? ($value > 0 && $value < 45)
        : ($value > 65);
}

function isNumber($value) {
    return is_numeric($value);
}

/* ================= CSV VALIDATION ================= */

$redirect = 1;

try {
    $fileName = $_FILES["file"]["tmp_name"];
    if ($_FILES["file"]["size"] <= 0) {
        throw new Exception("Empty file");
    }

    $file = fopen($fileName, "r");
    $i = 0;

    $district = $name = $id = $agency_name = $latitude = $longitude = $paddy = $active = -1;

    while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {

        /* HEADER ROW */
        if ($i == 0) {
            for ($j = 0; $j < count($column); $j++) {
                switch (trim($column[$j])) {
                    case "PC_District":       $district = $j; break;
                    case "PC_Name":           $name = $j; break;
                    case "PC_ID":             $id = $j; break;
                    case "Agency_Name":        $agency_name = $j; break;
                    case "PC_Latitude":       $latitude = $j; break;
                    case "PC_Longitude":      $longitude = $j; break;
                    case "Paddy_Procurement": $paddy = $j; break;
                    case "Active/Not-Active": $active = $j; break;
                }
            }

            if (
                $district < 0 || $name < 0 || $id < 0 || $agency_name < 0 ||
                $latitude < 0 || $longitude < 0 ||
                $paddy < 0 || $active < 0
            ) {
                echo "Error : You have modified Template Header, please check";
                exit();
            }
        }
        /* DATA ROW */
        else {
            if (!is_numeric($column[$latitude]) || $column[$latitude] <= 0 || $column[$latitude] >= 45) {
                echo "Error : Latitude must be greater than 0 and less than 45<br>";
                $redirect = 0;
            }

            if (!is_numeric($column[$longitude]) || $column[$longitude] <= 65) {
                echo "Error : Longitude must be more than 65<br>";
                $redirect = 0;
            }

            if (!isNumber($column[$paddy]) || floatval($column[$paddy]) < 0) {
                echo "Error : Check Paddy Value (Paddy procurement must not be negative)<br>";
                $redirect = 0;
            }

            if (!in_array($column[$district], $districts)) {
                echo "Error : Invalid District - ".$column[$district]."<br>";
                $redirect = 0;
            }

            if (
                !isset($column[$id]) ||
                !preg_match('/^[A-Za-z0-9]+$/', $column[$id])
            ) {
                echo "Error: PC ID should not contain spaces or any special characters: " . ($column[$id] ?? 'Missing') . "<br>";
                $redirect = 0;
            }

            if (!($column[$active] == 0 || $column[$active] == 1)) {
                echo "Error : Active value must be 0 or 1<br>";
                $redirect = 0;
            }
        }
        $i++;
    }
    fclose($file);

    if ($redirect == 0) exit();

} catch (Exception $e) {
    echo "Error : Please check CSV data";
    exit();
}

/* ================= INSERT DATA ================= */

$file = fopen($_FILES["file"]["tmp_name"], "r");
$i = 0;

while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
    if ($i > 0) {
        $PC = new PC();

        while (true) {
            $uniqueid = substr(uniqid("PC_"), 0, 15);
            $PC->setUniqueid($uniqueid);
            $numCheck = 0;
            $stmtCheck = mysqli_prepare($con, "SELECT 1 FROM pc1 WHERE uniqueid=?");
            if ($stmtCheck) {
                mysqli_stmt_bind_param($stmtCheck, "s", $uniqueid);
                mysqli_stmt_execute($stmtCheck);
                $resCheck = mysqli_stmt_get_result($stmtCheck);
                if ($resCheck) {
                    $numCheck = mysqli_num_rows($resCheck);
                }
                mysqli_stmt_close($stmtCheck);
            }
            if ($numCheck == 0) {
                break;
            }
        }

        $PC->setDistrict(ucwords(strtolower($column[$district])));
        $PC->setName($column[$name]);
        $PC->setId($column[$id]);
        $PC->setAgencyName($column[$agency_name]);
        $PC->setLatitude($column[$latitude]);
        $PC->setLongitude($column[$longitude]);
        $PC->setPaddy($column[$paddy]);
        $PC->setActive($column[$active]);

        $numInsertCheck = 0;
        $checkId = $PC->getId();
        $stmtInsertCheck = mysqli_prepare($con, "SELECT 1 FROM pc1 WHERE LOWER(PC_ID)=LOWER(?)");
        if ($stmtInsertCheck) {
            mysqli_stmt_bind_param($stmtInsertCheck, "s", $checkId);
            mysqli_stmt_execute($stmtInsertCheck);
            $resInsertCheck = mysqli_stmt_get_result($stmtInsertCheck);
            if ($resInsertCheck) {
                $numInsertCheck = mysqli_num_rows($resInsertCheck);
            }
            mysqli_stmt_close($stmtInsertCheck);
        }

        if ($numInsertCheck == 0) {
            $pDistrict = $PC->getDistrict();
            $pName = $PC->getName();
            $pId = $PC->getId();
            $pAgencyName = $PC->getAgencyName();
            $pLat = $PC->getLatitude();
            $pLon = $PC->getLongitude();
            $pPaddy = $PC->getPaddy();
            $pUid = $PC->getUniqueid();
            $pActive = $PC->getActive();
            $stmtInsert = mysqli_prepare($con, "INSERT INTO pc1 (PC_District, PC_Name, PC_ID, Agency_Name, PC_Lat, PC_Long, PC_Paddy, uniqueid, active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmtInsert) {
                mysqli_stmt_bind_param($stmtInsert, "sssssssss", $pDistrict, $pName, $pId, $pAgencyName, $pLat, $pLon, $pPaddy, $pUid, $pActive);
                mysqli_stmt_execute($stmtInsert);
                mysqli_stmt_close($stmtInsert);
            }
            writeLog("PC Added -> ".$PC->getName()." by ".$_SESSION['district_user']);
        } else {
            echo "Error : PC ID ".htmlspecialchars((string)$PC->getId(), ENT_QUOTES, 'UTF-8')." already exists<br>";
        }
    }
    $i++;
}
fclose($file);

echo "<script>window.location.href='../PC.php';</script>";
require('Fullui.php');
?>
