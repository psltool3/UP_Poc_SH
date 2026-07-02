<?php
require('pds_admin_p/util/Connection.php');

$queries = [
    "ALTER TABLE pc ADD COLUMN Revenue_District VARCHAR(255) DEFAULT NULL"
];

// Check if pc1 exists
$res = mysqli_query($con, "SHOW TABLES LIKE 'pc1'");
if (mysqli_num_rows($res) > 0) {
    $queries[] = "ALTER TABLE pc1 ADD COLUMN Revenue_District VARCHAR(255) DEFAULT NULL";
}

foreach ($queries as $query) {
    if (mysqli_query($con, $query)) {
        echo "Successfully executed: $query\n";
    } else {
        echo "Error executing query ($query): " . mysqli_error($con) . "\n";
    }
}
?>
