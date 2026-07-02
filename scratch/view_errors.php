<?php
$logFiles = [
    'c:\\xampp\\php\\logs\\php_error_log',
    'c:\\xampp\\apache\\logs\\error.log'
];

foreach ($logFiles as $logFile) {
    if (file_exists($logFile)) {
        echo "=== Errors in $logFile ===\n";
        $lines = file($logFile);
        $lastLines = array_slice($lines, -20);
        foreach ($lastLines as $line) {
            echo $line;
        }
        echo "\n";
    } else {
        echo "Log file $logFile does not exist\n";
    }
}
?>
