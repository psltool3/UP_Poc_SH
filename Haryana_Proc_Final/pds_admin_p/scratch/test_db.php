<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $con = mysqli_connect('localhost', 'root', 'Akshay#2001', 'haryana_proc');
    if ($con) {
        echo "SUCCESS: Connected to database successfully!\n";
        $result = mysqli_query($con, "SHOW TABLES;");
        echo "Tables in haryana_proc:\n";
        while ($row = mysqli_fetch_row($result)) {
            echo "- " . $row[0] . "\n";
        }
    } else {
        echo "FAILED: " . mysqli_connect_error() . "\n";
    }
} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
}
