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
    
    $columns = ["scenario","from","from_state","from_id","from_name","from_district","from_lat","from_long","to","to_state","to_id","to_name","to_district","to_lat","to_long","commodity","quantity","distance","status"];
    $month = $_GET['month'];
	$district = $_GET['district'];
	$parts = explode('_', $month);

	$year = $parts[0];
	$month = $parts[1];
	$day = $parts[2];
	$id = "";
	$stmt_opt = mysqli_prepare($con, "SELECT id FROM optimised_table_leg1 WHERE year=? AND month=? AND day=?");
	if ($stmt_opt) {
		mysqli_stmt_bind_param($stmt_opt, "sss", $year, $month, $day);
		mysqli_stmt_execute($stmt_opt);
		$result = mysqli_stmt_get_result($stmt_opt);
		if($result && mysqli_num_rows($result) > 0){
			$row = mysqli_fetch_assoc($result);
			$id = $row['id'];
		}
		mysqli_stmt_close($stmt_opt);
	}

	$tablename = "optimiseddata_leg1_".$id;
	$whTablename = "warehouse_leg1_".$id;
	$validTable = null;
	$validWhTable = null;
	if (!empty($id) && preg_match('/^[a-zA-Z0-9_]+$/', $id)) {
		$stmt_tbl = mysqli_prepare($con, "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
		if ($stmt_tbl) {
			mysqli_stmt_bind_param($stmt_tbl, "s", $tablename);
			mysqli_stmt_execute($stmt_tbl);
			$res_tbl = mysqli_stmt_get_result($stmt_tbl);
			if ($res_tbl && ($tblRow = mysqli_fetch_row($res_tbl))) {
				$validTable = $tblRow[0];
			}
			mysqli_stmt_close($stmt_tbl);
		}
		$stmt_wh_tbl = mysqli_prepare($con, "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
		if ($stmt_wh_tbl) {
			mysqli_stmt_bind_param($stmt_wh_tbl, "s", $whTablename);
			mysqli_stmt_execute($stmt_wh_tbl);
			$res_wh_tbl = mysqli_stmt_get_result($stmt_wh_tbl);
			if ($res_wh_tbl && ($tblRow = mysqli_fetch_row($res_wh_tbl))) {
				$validWhTable = $tblRow[0];
			}
			mysqli_stmt_close($stmt_wh_tbl);
		}
	}
	$result = false;
	if ($validTable) {
		if($district=="" OR $district=="all"){
			$result = mysqli_query($con, "SELECT * FROM `" . $validTable . "` WHERE 1");
		} else {
			$stmt = mysqli_prepare($con, "SELECT * FROM `" . $validTable . "` WHERE to_district=?");
			if ($stmt) { mysqli_stmt_bind_param($stmt, "s", $district); mysqli_stmt_execute($stmt); $result = mysqli_stmt_get_result($stmt); }
		}
	}
    $numrows = $result ? mysqli_num_rows($result) : 0;
    $tableData = array();
    array_push($tableData,$columns);

    if($numrows>0){
        while($row = mysqli_fetch_array($result)){
			if($row['new_id_admin']!=null or $row['new_id_admin']!=""){
				$new_id = $row['new_id_admin'];
				if ($validWhTable) {
					$stmtWh = mysqli_prepare($con, "SELECT latitude,longitude,district FROM `" . $validWhTable . "` WHERE id=?");
					if ($stmtWh) {
						mysqli_stmt_bind_param($stmtWh, "s", $new_id);
						mysqli_stmt_execute($stmtWh);
						$result_warehouse = mysqli_stmt_get_result($stmtWh);
						if($result_warehouse && mysqli_num_rows($result_warehouse)!=0){
							$row_warehouse = mysqli_fetch_assoc($result_warehouse);
							$row["from_lat"] = $row_warehouse['latitude'];
							$row["from_long"] = $row_warehouse['longitude'];
							$row["from_district"] = $row_warehouse['district'];
						}
						mysqli_stmt_close($stmtWh);
					}
				}
				$row["from_id"] = $row['new_id_admin'];
				$row["from_name"] = $row['new_name_admin'];
				$row["distance"] = $row['new_distance_admin'];
			}
			else if(($row['new_id_district']!=null or $row['new_id_district']!="") and $row['admin_approve']=="yes"){
				$new_id = $row['new_id_district'];
				if ($validWhTable) {
					$stmtWh = mysqli_prepare($con, "SELECT latitude,longitude,district FROM `" . $validWhTable . "` WHERE id=?");
					if ($stmtWh) {
						mysqli_stmt_bind_param($stmtWh, "s", $new_id);
						mysqli_stmt_execute($stmtWh);
						$result_warehouse = mysqli_stmt_get_result($stmtWh);
						if($result_warehouse && mysqli_num_rows($result_warehouse)!=0){
							$row_warehouse = mysqli_fetch_assoc($result_warehouse);
							$row["from_lat"] = $row_warehouse['latitude'];
							$row["from_long"] = $row_warehouse['longitude'];
							$row["from_district"] = $row_warehouse['district'];
						}
						mysqli_stmt_close($stmtWh);
					}
				}
				$row["from_id"] = $row['new_id_district'];
				$row["from_name"] = $row['new_name_district'];
				$row["distance"] = $row['new_distance_district'];
			}
            $temp = array();
            for($i=0;$i<count($columns);$i++){
                array_push($temp,$row[$columns[$i]]);
            }
            array_push($tableData,$temp);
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
function outputCSV($data) {
    $output = fopen('php://output', 'w');
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
}

exit();