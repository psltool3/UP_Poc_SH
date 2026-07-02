<?php
require('c:/xampp/htdocs/Haryana_Procu_P/pds_district_p/util/Connection.php');

$query = "SHOW CREATE TABLE pc";
$result = mysqli_query($con, $query);
if ($result) {
    $row = mysqli_fetch_array($result);
    echo $row[1];
} else {
    echo "Error: " . mysqli_error($con);
}
?>
