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

    $columns = ["district", "name", "id", "warehousetype", "latitude", "longitude", "raw_rice", "parboiled_rice", "storage_rice", "storage_parboiled_rice", "storage", "active"];
    $display_headers = ["District", "Name of Warehouse", "Warehouse ID", "Warehouse Type", "Latitude", "Longitude", "Raw Rice(Qtl)", "Parboiled Rice(Qtl)", "Storage Rice(Qtl)", "Storage Parboiled Rice(Qtl)", "Allocated(Qtl)", "Status"];
    $tablename = $_GET['tableName'];

    $tableData = array();
    array_push($tableData, $display_headers);

    $validTable = null;
    $tblRes = mysqli_query($con, "SHOW TABLES");
    if ($tblRes) {
        while ($tblRow = mysqli_fetch_row($tblRes)) {
            if ($tblRow[0] === $tablename) { $validTable = $tblRow[0]; break; }
        }
    }
    if ($validTable === null) { http_response_code(400); exit; }
    $query = "SELECT * FROM `" . $validTable . "` WHERE 1";
    $result = mysqli_query($con, $query);
    $numrows = mysqli_num_rows($result);

    if ($numrows > 0) {
        while ($row = mysqli_fetch_array($result)) {
            $temp = array();
            for ($i = 0; $i < count($columns); $i++) {
                $colName = $columns[$i];
                $val = isset($row[$colName]) ? $row[$colName] : "";

                if ($colName == "storage" && (!isset($row['storage']) || $row['storage'] == 0)) {
                    if (isset($row['raw_rice'])) {
                        $val = (float)$row['raw_rice'] + (float)$row['parboiled_rice'];
                    } elseif (isset($row['incoming_min_mota'])) {
                        $val = (float)$row['incoming_min_mota'] + (float)$row['incoming_min_patla'] + (float)$row['incoming_min_saran'];
                    } elseif (isset($row['mota'])) {
                        $val = (float)$row['mota'] + (float)$row['patla'] + (float)$row['saran'];
                    }
                }

                if ($colName == "active") {
                    $val = ($val == "1" || $val == "Active") ? "Active" : "Inactive";
                }
                
                if ($colName == "from_id") {
                    if (strlen($row["new_id"]) > 0 and $row["approve"] == "yes") {
                        array_push($temp, $row["new_id"]);
                    } else {
                        array_push($temp, $val);
                    }
                } else {
                    array_push($temp, $val);
                }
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
            $columnIndex = 1;
            foreach ($columns as $columnName) {
                $sheet->setCellValueByColumnAndRow($columnIndex, 1, $columnName);
                $columnIndex++;
            }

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
            $pdf->SetFont('helvetica', '', 7); // Font family, style (empty for regular), and size (8)
            foreach ($tableData as $row) {
                foreach ($row as $col) {
                    $pdf->Cell(22, 5, $col, 1, 0, 'C', true);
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

//exit();