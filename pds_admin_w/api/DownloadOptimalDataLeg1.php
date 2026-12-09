<?php

require('../util/Connection.php');
require('../util/SessionFunction.php');
if (!SessionCheck()) { http_response_code(403); exit('Unauthorized access.'); }
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$id = "";
$month = "";
$year = "";
$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
$result = mysqli_query($con,$query);
if($row = mysqli_fetch_array($result))
{
	$id = $row["id"];
	$month = $row["month"];
	$year = $row["year"];
}


// Check if format is specified in GET request
if (isset($_GET['format'])) {
    $format = $_GET['format'];
	$district = isset($_GET['district']) ? $_GET['district'] : '';
    
	$type = isset($_GET['type']) ? $_GET['type'] : '';

	if($type == "rollout"){
		$columns = ["scenario","from","from_state","from_id","from_name","from_district","from_revenue_district","from_lat","from_long","to","to_state","to_id","to_name","to_district","to_revenue_district","to_lat","to_long","commodity","quantity","distance","status"];
		$headers = ["Scenario","From","From_State","From_ID","From_Name","From_District","From_Revenue_District","From_Lat","From_Long","To","To_State","To_ID","To_Name","To_District","To_Revenue_District","To_Lat","To_Long","Commodity","Quantity(Qtl)","Distance(Km)","Status"];

		$columns_pdf = ["scenario","from","from_state","from_id","from_name","from_district","from_revenue_district","from_lat","from_long","to","to_state","to_id","to_name","to_district","to_revenue_district","to_lat","to_long","commodity","quantity","distance","status"];
		$headers_pdf = ["Scenario","From","From_State","From_ID","From_Name","From_District","From_Revenue_District","From_Lat","From_Long","To","To_State","To_ID","To_Name","To_District","To_Revenue_District","To_Lat","To_Long","Commodity","Quantity(Qtl)","Distance(Km)","Status"];
	} else {
		$columns = ["scenario","from","from_state","from_id","from_name","from_district","from_revenue_district","from_lat","from_long","to","to_state","to_id","to_name","to_district","to_revenue_district","to_lat","to_long","commodity","quantity","distance","approve_district","reason_district","approve_admin"];
		$headers = ["Scenario","From","From_State","From_ID","From_Name","From_District","From_Revenue_District","From_Lat","From_Long","To","To_State","To_ID","To_Name","To_District","To_Revenue_District","To_Lat","To_Long","Commodity","Quantity(Qtl)","Distance(Km)","Implemented / Non Implemented","District Reason","Approve/Not Approve"];

		$columns_pdf = ["scenario","from","from_id","from_name","from_district","from_revenue_district","from_lat","from_long","to","to_id","to_name","to_district","to_revenue_district","to_lat","to_long","commodity","quantity","distance","approve_district","reason_district","approve_admin"];
		$headers_pdf = ["Scenario","From","From_ID","From_Name","From_District","From_Revenue_District","From_Lat","From_Long","To","To_ID","To_Name","To_District","To_Revenue_District","To_Lat","To_Long","Commodity","Quantity(Qtl)","Distance(Km)","Implemented / Non Implemented","District Reason","Approve/Not Approve"];
	}

	$query = "SELECT * FROM optimised_table_leg1 ORDER BY last_updated DESC LIMIT 1";
	$foundMonthRow = false;
	if (isset($_GET['month']) && $_GET['month'] != "") {
		$parts = explode('_', $_GET['month']);
		if (count($parts) >= 3) {
			$year = $parts[0];
			$month = $parts[1];
			$day = $parts[2];
			$stmt_month = mysqli_prepare($con, "SELECT id, month, year FROM optimised_table_leg1 WHERE year=? AND month=? AND day=?");
			if ($stmt_month) {
				mysqli_stmt_bind_param($stmt_month, "sss", $year, $month, $day);
				mysqli_stmt_execute($stmt_month);
				$res_month = mysqli_stmt_get_result($stmt_month);
				if ($res_month && mysqli_num_rows($res_month) > 0) {
					$row = mysqli_fetch_array($res_month);
					$id = $row["id"];
					$month = $row["month"];
					$year = $row["year"];
					$foundMonthRow = true;
				}
				mysqli_stmt_close($stmt_month);
			}
		}
	}
	if (!$foundMonthRow) {
		$result = mysqli_query($con,$query);
		if($row = mysqli_fetch_array($result))
		{
			$id = $row["id"];
			$month = $row["month"];
			$year = $row["year"];
		}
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
		if($type == "rollout"){
			if($district!="" and strtolower($district)!="all"){
				$stmt = mysqli_prepare($con, "SELECT * FROM `" . $validTable . "` WHERE to_district=? AND status='implemented'");
				if ($stmt) { mysqli_stmt_bind_param($stmt, "s", $district); mysqli_stmt_execute($stmt); $result = mysqli_stmt_get_result($stmt); }
			} else {
				$result = mysqli_query($con, "SELECT * FROM `" . $validTable . "` WHERE status='implemented'");
			}
		} else {
			if($district!="" and strtolower($district)!="all"){
				$stmt = mysqli_prepare($con, "SELECT * FROM `" . $validTable . "` WHERE to_district=?");
				if ($stmt) { mysqli_stmt_bind_param($stmt, "s", $district); mysqli_stmt_execute($stmt); $result = mysqli_stmt_get_result($stmt); }
			} else {
				$result = mysqli_query($con, "SELECT * FROM `" . $validTable . "` WHERE 1");
			}
		}
	}
    $numrows = $result ? mysqli_num_rows($result) : 0;
    $tableData = array();
	$tableData_pdf = array();
    array_push($tableData,$headers);
    array_push($tableData_pdf,$headers_pdf);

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
				$row["from_revenue_district"] = "";
			}
			else if(($row['new_id_district']!=null or $row['new_id_district']!="") and $row['approve_admin']=="yes"){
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
				$row["from_revenue_district"] = "";
			}
			$row["from"] = (strtolower($row["from"]) == "depot" || strtolower($row["from"]) == "warehouse") ? "PC" : $row["from"];
			$row["to"] = (strtolower($row["to"]) == "fps" || strtolower($row["to"]) == "mill" || strtolower($row["to"]) == "depot") ? "Warehouse" : $row["to"];
			$row["commodity"] = $row["commodity"] ? $row["commodity"] : "Wheat";
			$row["from_state"] = "Uttar Pradesh";
			$row["to_state"] = "Uttar Pradesh";

			if (!isset($row['from_revenue_district']) || $row['from_revenue_district'] === null || $row['from_revenue_district'] === '') {
				$from_rev = '';
				if (isset($row['From_Revenue_District']) && !empty($row['From_Revenue_District'])) {
					$from_rev = $row['From_Revenue_District'];
				} else if (isset($row['from_Revenue_District']) && !empty($row['from_Revenue_District'])) {
					$from_rev = $row['from_Revenue_District'];
				}
				$row['from_revenue_district'] = $from_rev;
			}
			if (empty($row['from_revenue_district'])) {
				$from_id_val = $row['from_id'];
				$from_type = strtolower($row['from']);
				if ($from_type == 'pc') {
					$stmtQ1 = mysqli_prepare($con, "SELECT Agency_Name FROM pc1 WHERE PC_ID=?");
					$r1 = false;
					if ($stmtQ1) {
						mysqli_stmt_bind_param($stmtQ1, "s", $from_id_val);
						mysqli_stmt_execute($stmtQ1);
						$r1 = mysqli_stmt_get_result($stmtQ1);
					}
					if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['Agency_Name'])) {
						$row['from_revenue_district'] = $row1['Agency_Name'];
					} else {
						$stmtQ1Fb = mysqli_prepare($con, "SELECT PC_District FROM pc WHERE PC_ID=?");
						if ($stmtQ1Fb) {
							mysqli_stmt_bind_param($stmtQ1Fb, "s", $from_id_val);
							mysqli_stmt_execute($stmtQ1Fb);
							$r1_fallback = mysqli_stmt_get_result($stmtQ1Fb);
							if ($r1_fallback && ($row1_fallback = mysqli_fetch_assoc($r1_fallback))) {
								$row['from_revenue_district'] = $row1_fallback['PC_District'];
							}
							mysqli_stmt_close($stmtQ1Fb);
						}
					}
					if ($stmtQ1) { mysqli_stmt_close($stmtQ1); }
				} else if ($from_type == 'warehouse' || $from_type == 'depot') {
					$stmtQ1 = mysqli_prepare($con, "SELECT agency_name FROM warehouse WHERE id=?");
					if ($stmtQ1) {
						mysqli_stmt_bind_param($stmtQ1, "s", $from_id_val);
						mysqli_stmt_execute($stmtQ1);
						$r1 = mysqli_stmt_get_result($stmtQ1);
						if ($r1 && ($row1 = mysqli_fetch_assoc($r1)) && !empty($row1['agency_name'])) {
							$row['from_revenue_district'] = $row1['agency_name'];
						}
						mysqli_stmt_close($stmtQ1);
					}
				}
			}

			if (!isset($row['to_revenue_district']) || $row['to_revenue_district'] === null || $row['to_revenue_district'] === '') {
				$to_rev = '';
				if (isset($row['To_Revenue_District']) && !empty($row['To_Revenue_District'])) {
					$to_rev = $row['To_Revenue_District'];
				} else if (isset($row['to_Revenue_District']) && !empty($row['to_Revenue_District'])) {
					$to_rev = $row['to_Revenue_District'];
				}
				$row['to_revenue_district'] = $to_rev;
			}
			if (empty($row['to_revenue_district'])) {
				$to_id_val = $row['to_id'];
				$to_type = strtolower($row['to']);
				if ($to_type == 'warehouse' || $to_type == 'depot') {
					$stmtQ2 = mysqli_prepare($con, "SELECT agency_name FROM warehouse WHERE id=?");
					if ($stmtQ2) {
						mysqli_stmt_bind_param($stmtQ2, "s", $to_id_val);
						mysqli_stmt_execute($stmtQ2);
						$r2 = mysqli_stmt_get_result($stmtQ2);
						if ($r2 && ($row2 = mysqli_fetch_assoc($r2)) && !empty($row2['agency_name'])) {
							$row['to_revenue_district'] = $row2['agency_name'];
						}
						mysqli_stmt_close($stmtQ2);
					}
				}
			}
			$imp_val = "";
			$app_dist = strtolower(trim($row['approve_district'] ?? ''));
			$status_val = strtolower(trim($row['status'] ?? ''));
			$raw_implemented = strtolower(trim($row['implemented'] ?? ''));

			if ($app_dist == 'yes' || $app_dist == 'implemented' || $status_val == 'implemented' || $raw_implemented == 'yes' || $raw_implemented == 'implemented') {
				$imp_val = "Implemented";
			} else if ($app_dist == 'no' || $app_dist == 'non implemented' || $status_val == 'no' || $status_val == 'non implemented' || $raw_implemented == 'no' || $raw_implemented == 'non implemented') {
				$imp_val = "Non Implemented";
			} else {
				$imp_val = "";
			}
			$row["implemented"] = $imp_val;
			$row["status"] = $imp_val;

			if (isset($row['approve_district']) && $row['approve_district'] !== '') {
				if ($row['approve_district'] === 'yes') {
					$row['approve_district'] = 'Implemented';
				} elseif ($row['approve_district'] === 'no') {
					$row['approve_district'] = 'Non Implemented';
				} elseif ($row['approve_district'] === 'same') {
					$row['approve_district'] = 'Same';
				}
			} else {
				$row['approve_district'] = '';
			}

			if (isset($row['approve_admin']) && $row['approve_admin'] !== '') {
				if ($row['approve_admin'] === 'yes') {
					$row['approve_admin'] = 'Approved';
				} elseif ($row['approve_admin'] === 'no') {
					$row['approve_admin'] = 'System Generated';
				}
			} else {
				$row['approve_admin'] = '';
			}

            $temp = array();
			$temp_pdf = array();
            for($i=0;$i<count($columns);$i++){
                array_push($temp,$row[$columns[$i]]);
            }
            for($i=0;$i<count($columns_pdf);$i++){
                array_push($temp_pdf,$row[$columns_pdf[$i]]);
            }
            array_push($tableData,$temp);
            array_push($tableData_pdf,$temp_pdf);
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

            $pdf = new FPDF('L', 'mm', 'A4');
			$pdf->AddPage();
			$pdf->SetFont('Arial', 'B', 15); // Set initial font size

			// Calculate column width based on the number of columns and page width
			$pageWidth = $pdf->GetPageWidth() - 20; // Subtract margins (10 mm each side)
			$numCols = count($tableData_pdf[0]) + 2; // Assuming all rows have the same number of columns
			$colWidth = $pageWidth / $numCols;
			$originalColWidth = $colWidth;

			// Function to add a row to the PDF with dynamic font size adjustment
			function addRow($pdf, $row, $colWidth, $isHeader = false) {
				global $originalColWidth;
				global $colWidth;
				$pdf->SetFillColor($isHeader ? 200 : 255, $isHeader ? 220 : 255, $isHeader ? 255 : 255);
				$i = 0;
				foreach ($row as $col) {
					$i = $i + 1;
					if($i==13){
						$colWidth = $colWidth*3;
					}else{
						$colWidth = $originalColWidth;
					}
					$fontSize = 12;
					$pdf->SetFont('Arial', 'B', $fontSize);
					// Reduce font size if text is too wide for the cell
					while ($pdf->GetStringWidth($col) > $colWidth - 2 && $fontSize > 1) {
						$fontSize -= 1;
						$pdf->SetFont('Arial', 'B', $fontSize);
					}
					$pdf->Cell($colWidth, 10, $col, 1, 0, 'C', true);
				}
				$pdf->Ln();
			}

			// Add the header
			addRow($pdf, $tableData_pdf[0], $colWidth, true);

			// Add the data rows
			$rowHeight = 10;
			$maxRowsPerPage = ($pdf->GetPageHeight() - 20) / $rowHeight; // Subtract margins (10 mm each top and bottom)

			for ($i = 1; $i < count($tableData_pdf); $i++) {
				if ($pdf->GetY() + $rowHeight > $pdf->GetPageHeight() - 10) { // Check if we need to add a new page
					$pdf->AddPage();
					addRow($pdf, $tableData_pdf[0], $colWidth, true); // Add the header again on the new page
				}
				addRow($pdf, $tableData_pdf[$i], $colWidth);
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