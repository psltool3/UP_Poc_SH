<?php
require('c:/xampp/htdocs/Haryana_Procu_P/pds_district_p/util/Connection.php');

$query = "CREATE TABLE `pc1` (
  `uniqueid` varchar(15) NOT NULL,
  `PC_District` varchar(255) DEFAULT NULL,
  `PC_Name` varchar(255) DEFAULT NULL,
  `PC_ID` varchar(255) DEFAULT NULL,
  `Agency_Name` varchar(255) DEFAULT NULL,
  `PC_Lat` varchar(255) DEFAULT NULL,
  `PC_Long` varchar(255) DEFAULT NULL,
  `PC_Paddy` varchar(255) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`uniqueid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($con, $query)) {
    echo "Table pc1 created successfully";
} else {
    echo "Error creating table: " . mysqli_error($con);
}
?>
