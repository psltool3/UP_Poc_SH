<?php
require('util/Connection.php');
$query = "ALTER TABLE login ADD COLUMN permission varchar(100)";
if (mysqli_query($con, $query)) {
    echo "Success: Brought back permission column\n";
} else {
    echo "Error: " . mysqli_error($con) . "\n";
}
?>
