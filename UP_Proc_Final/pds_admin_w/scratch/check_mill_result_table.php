<?php
require('util/Connection.php');
$res = mysqli_query($con, "SHOW TABLES LIKE 'mill_%'");
$row = mysqli_fetch_row($res);
if ($row) {
    $table = $row[0];
    echo "Table: $table\n";
    $res2 = mysqli_query($con, "DESCRIBE $table");
    while($row2 = mysqli_fetch_assoc($res2)) {
        echo $row2['Field'] . " - " . $row2['Type'] . "\n";
    }
} else {
    echo "No mill_ result tables found.\n";
}
?>
