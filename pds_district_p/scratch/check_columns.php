<?php
$con = mysqli_connect('localhost','root','','haryana2');
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "PC Table Columns:\n";
$res = mysqli_query($con, "DESCRIBE pc");
while($row = mysqli_fetch_assoc($res)) {
    echo $row['Field'] . "\n";
}

echo "\nMill Table Columns:\n";
$res = mysqli_query($con, "DESCRIBE mill");
while($row = mysqli_fetch_assoc($res)) {
    echo $row['Field'] . "\n";
}
?>
