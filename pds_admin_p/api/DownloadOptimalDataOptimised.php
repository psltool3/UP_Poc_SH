<?php

require('../util/Connection.php');
require('../util/SessionFunction.php');
if (!SessionCheck()) { http_response_code(403); exit('Unauthorized access.'); }
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


// Check if format is specified in GET request
if (isset($_GET['format'])) {
    $format = $_GET['format'];

    $columns = ["scenario", "from", "from_state", "from_id", "from_name", "from_district", "from_lat", "from_long", "to", "to_state", "to_id", "to_name", "to_district", "to_lat", "to_long", "commodity", "quantity", "distance"];

    $tablename = $_GET['tableName'];
    $district = $_GET['district'];

    $tableData = array();
    array_push($tableData, $columns);

    $validTable = null;
    $tblRes = mysqli_query($con, "SHOW TABLES");
    if ($tblRes) {
        while ($tblRow = mysqli_fetch_row($tblRes)) {
            if ($tblRow[0] === $tablename) { $validTable = $tblRow[0]; break; }
        }
    }
    if ($validTable === null) { http_response_code(400); exit; }
    $result = false;
    if ($district == "all") {
        $result = mysqli_query($con, "SELECT * FROM `" . $validTable . "` WHERE 1");
    } else {
        $stmt = mysqli_prepare($con, "SELECT * FROM `" . $validTable . "` WHERE to_district = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $district);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
        }
    }
    $numrows = $result ? mysqli_num_rows($result) : 0;

    if ($numrows > 0) {
        while ($row = mysqli_fetch_array($result)) {
            if ($row['new_id_admin'] != null or $row['new_id_admin'] != "") {
                $id = $row['new_id_admin'];
                $stmtWh = mysqli_prepare($con, "SELECT latitude,longitude,district FROM warehouse WHERE id=?");
                if ($stmtWh) {
                    mysqli_stmt_bind_param($stmtWh, "s", $id);
                    mysqli_stmt_execute($stmtWh);
                    $result_warehouse = mysqli_stmt_get_result($stmtWh);
                    if ($result_warehouse && mysqli_num_rows($result_warehouse) != 0) {
                        $row_warehouse = mysqli_fetch_assoc($result_warehouse);
                        $row["from_lat"] = $row_warehouse['latitude'];
                        $row["from_long"] = $row_warehouse['longitude'];
                        $row["from_district"] = $row_warehouse['district'];
                    }
                    mysqli_stmt_close($stmtWh);
                }
                $row["from_id"] = $row['new_id_admin'];
                $row["from_name"] = $row['new_name_admin'];
                $row["distance"] = $row['new_distance_admin'];
            } else if (($row['new_id_district'] != null or $row['new_id_district'] != "") and $row['admin_approve'] == "yes") {
                $id = $row['new_id_district'];
                $stmtWh = mysqli_prepare($con, "SELECT latitude,longitude,district FROM warehouse WHERE id=?");
                if ($stmtWh) {
                    mysqli_stmt_bind_param($stmtWh, "s", $id);
                    mysqli_stmt_execute($stmtWh);
                    $result_warehouse = mysqli_stmt_get_result($stmtWh);
                    if ($result_warehouse && mysqli_num_rows($result_warehouse) != 0) {
                        $row_warehouse = mysqli_fetch_assoc($result_warehouse);
                        $row["from_lat"] = $row_warehouse['latitude'];
                        $row["from_long"] = $row_warehouse['longitude'];
                        $row["from_district"] = $row_warehouse['district'];
                    }
                    mysqli_stmt_close($stmtWh);
                }
                $row["from_id"] = $row['new_id_district'];
                $row["from_name"] = $row['new_name_district'];
                $row["distance"] = $row['new_distance_district'];
            }
            $display_commodity = $row["commodity"];
            $displayFrom = $row["from"];
            $displayTo = $row["to"];

            if(strpos($tablename, "leg1_") !== false){
                $display_commodity = "Rice";
                
                if(strtolower($displayFrom) == "depot") $displayFrom = "Mill";
                if(strtolower($displayTo) == "fps") $displayTo = "Warehouse";
                if(strtolower($displayTo) == "depot") $displayTo = "Warehouse";
            } else {
                $display_commodity = "Paddy";
                
                if(strtolower($displayFrom) == "depot") $displayFrom = "PC";
                if(strtolower($displayTo) == "fps") $displayTo = "Mill";
                if(strtolower($displayTo) == "depot") $displayTo = "Warehouse";
            }

            $row["commodity"] = $display_commodity;
            $row["from"] = $displayFrom;
            $row["to"] = $displayTo;
            $row["from_state"] = "Uttar Pradesh";
            $row["to_state"] = "Uttar Pradesh";

            $temp = array();
            for ($i = 0; $i < count($columns); $i++) {
                array_push($temp, $row[$columns[$i]]);
            }
            array_push($tableData, $temp);
        }
    }


    // Filename for the downloaded file
    $filename = 'table_data';

    // Set headers for the chosen format
    switch ($format) {
        case 'csv':
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
            outputCSV($tableData);
            break;

        case 'xlsx':
            // Create a new PhpSpreadsheet object
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Set column names as the first row
            /*$columnIndex = 1;
            foreach ($columns as $columnName) {
                $sheet->setCellValueByColumnAndRow($columnIndex, 1, $columnName);
                $columnIndex++;
            }*/

            // Insert data tableData
            $rowIndex = 1;
            foreach ($tableData as $rowData) {
                $columnIndex = 1;
                foreach ($rowData as $value) {
                    $sheet->setCellValueByColumnAndRow($columnIndex, $rowIndex, $value);
                    $columnIndex++;
                }
                $rowIndex++;
            }


            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            break;

        case 'pdf':
            require('fpdf/fpdf.php');

            $pdf = new FPDF();
            $pdf->AddPage();
            $pdf->SetFont('Arial', 'B', 0);

            // Highlight the first row as header
            $pdf->SetFillColor(200, 220, 255); // Set background color
            $pdf->SetTextColor(0); // Reset text color
            $case = 0;
            foreach ($tableData as $row) {
                foreach ($row as $col) {
                    $pdf->Cell(30, 10, $col, 1, 0, 'C', true);
                }
                $pdf->Ln();
                $pdf->SetFillColor(255, 255, 255);
            }

            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
            echo $pdf->Output('S');
            break;

        default:
            echo 'Error : Invalid format specified.';
            break;
    }
} else {
    echo 'Error : Please specify a format in the GET request (e.g., ?format=pdf).';
}



// Function to output CSV data
function outputCSV($data)
{
    $output = fopen('php://output', 'w');
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
}

exit();