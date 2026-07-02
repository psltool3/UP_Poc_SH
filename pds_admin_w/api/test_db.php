<?php
require('../util/Connection.php');
$res = mysqli_query($con, 'SELECT id FROM optimised_table ORDER BY last_updated DESC LIMIT 1');
if($row = mysqli_fetch_assoc($res)) {
    $id = $row['id'];
    $table = 'optimiseddata_' . $id;
    echo "Latest table: " . $table . "\n";
    $res2 = mysqli_query($con, 'SHOW COLUMNS FROM ' . $table);
    while($col = mysqli_fetch_array($res2)) {
        echo $col[0] . "\n";
    }
} else {
    echo "No tables found in optimised_table.";
}
?>
