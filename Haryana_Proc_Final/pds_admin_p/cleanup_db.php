<?php
require('util/Connection.php');

$query_table = "SELECT * FROM optimised_table_leg1 WHERE 1";
$result_table = mysqli_query($con, $query_table);

$deleted = 0;
while($row_table = mysqli_fetch_assoc($result_table)){
    $id = $row_table['id'];
    $tablename = "optimiseddata_leg1_".$id;
    
    // Check if table exists
    $check = mysqli_query($con, "SHOW TABLES LIKE '$tablename'");
    if(mysqli_num_rows($check) == 0) {
        // Orphan record! Delete it.
        mysqli_query($con, "DELETE FROM optimised_table_leg1 WHERE id='$id'");
        echo "Deleted orphan record: $id\n";
        $deleted++;
    }
}
echo "Cleanup complete. Deleted $deleted orphan records.\n";
?>
