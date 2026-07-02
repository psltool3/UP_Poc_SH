<?php
require('pds_admin_p/util/Connection.php');

$result = mysqli_query($con, "SHOW TABLES");
if ($result) {
    echo "Tables in database:\n";
    while ($row = mysqli_fetch_array($result)) {
        echo " - " . $row[0] . "\n";
    }
} else {
    echo "Error: " . mysqli_error($con) . "\n";
}
?>
