<?php
require('util/Connection.php');
require('util/SessionCheck.php');
require('Header.php');

$id = preg_replace('/[^a-zA-Z0-9_]/', '', (string)($_POST['id'] ?? ''));
if (isset($_POST['step']) && $_POST['step'] == 'leg1') {
    $tablename = "warehouse_leg1_".$id;
} else {
    $tablename = "warehouse_".$id;
}

?>
<input type="hidden" id="view_tablename" value="<?php echo htmlspecialchars($tablename, ENT_QUOTES, 'UTF-8'); ?>" />
<style>
     td {
            font-size: 16px; /* Increase font size for table headers and data cells */
        }
        .table thead tr th {
    background-color: #95b75d !important;
    /* border: 2px solid #777; */
    color: black;
    /* Optional: Font size for table header */
}
    </style>

                <!-- START BREADCRUMB -->
                <ul class="breadcrumb">
                    <li><a href="Warehouse.php">Home</a></li>
                    <li class="active">Warehouse View</li>
                </ul>
                <!-- END BREADCRUMB -->


				<!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap">

                    <div class="row">
                        <div class="col-md-12">

                            <!-- START SIMPLE DATATABLE -->
                            <div class="panel panel-default">
							<div class="panel-heading">
                                    <h3 class="panel-title">Warehouse</h3>
                                </div>
								<div style="float:right" style="margin:10px">
									<button id="downloadCSV" class="btn btn-warning" style="margin-bottom: 10px;" type="button">Download CSV</button>
									<button id="downloadXLSX" class="btn btn-success" style="margin-bottom: 10px;" type="button">Download XLSX</button>
								</div>
                                <div class="panel-body">
                                 <div class="table-responsive">
                                    <table id="export_table" class="table datatable">
                                        <thead>
                                            <tr>
												<th style="font-size:15px">District</th>
												<th style="font-size:15px">Name of Warehouse</th>
												<th style="font-size:15px">Warehouse ID</th>
												<th style="font-size:15px">Revenue District</th>
												<th style="font-size:15px">Warehouse Type</th>
												<th style="font-size:15px">Latitude</th>
												<th style="font-size:15px">Longitude</th>
												<th style="font-size:15px">Warehouse_Capacity_Available</th>
												<th style="font-size:16px">Status</th>
												
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
										
										$validTable = null;
										$tblRes = mysqli_query($con, "SHOW TABLES");
										if ($tblRes) {
											while ($tblRow = mysqli_fetch_row($tblRes)) {
												if ($tblRow[0] === $tablename) { $validTable = $tblRow[0]; break; }
											}
										}
										$result = $validTable ? mysqli_query($con, "SELECT * FROM `" . $validTable . "` WHERE 1") : false;
										$numrows = $result ? mysqli_num_rows($result) : 0;
										while($row = mysqli_fetch_array($result))
										{
											$status = isset($row['active']) ? $row['active'] : '';
											if($status==1){
												$status = "<span style='padding:5px' class='btn-success btn-rounded'>Active</span>";
											}
											else{
												$status = "<span style='padding:5px' class='btn-danger btn-rounded'>InActive</span>";
											}
											
											$revenue_district = isset($row['WH_Revenue_District']) ? $row['WH_Revenue_District'] : (isset($row['agency_name']) ? $row['agency_name'] : 'N/A');
											$wtype = isset($row['warehousetype']) ? $row['warehousetype'] : (isset($row['type']) ? $row['type'] : 'N/A');
											$capacity = isset($row['Warehouse_Capacity_Available']) ? $row['Warehouse_Capacity_Available'] : '';
											
											echo "<tr><td>{$row['district']}</td>".
											"<td>{$row['name']}</td>".
											"<td>{$row['id']}</td>".
											"<td>{$revenue_district}</td>".
											"<td>{$wtype}</td>".
											"<td>{$row['latitude']}</td>".
											"<td>{$row['longitude']}</td>".
											"<td>{$capacity}</td>".
											"<td>$status</td></tr>";
										}
										
										?>
                                        </tbody>
                                    </table>
                                  </div>
                                </div>
                            </div>
                            <!-- END SIMPLE DATATABLE -->

                        </div>
                    </div>

                </div>
                <!-- PAGE CONTENT WRAPPER -->
            </div>
            <!-- END PAGE CONTENT -->
        </div>
        <!-- END PAGE CONTAINER -->



    <!-- START SCRIPTS -->
        <!-- START PLUGINS -->
        <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap.min.js"></script>
        <!-- END PLUGINS -->

        <!-- THIS PAGE PLUGINS -->
        <script type='text/javascript' src='js/plugins/icheck/icheck.min.js'></script>
        <script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
        <script type="text/javascript" src="js/plugins/datatables/jquery.dataTables.min.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/tableExport.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jquery.base64.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/html2canvas.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jspdf/libs/sprintf.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jspdf/jspdf.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jspdf/libs/base64.js"></script>
		
		
        <script type="text/javascript" src="js/plugins.js"></script>
        <script type="text/javascript" src="js/actions.js"></script>
        <!-- END PAGE PLUGINS -->

        <!-- START TEMPLATE -->
       
        <!-- END TEMPLATE -->
		
		<script>
		function getDateString(){
			var currentDate = new Date();
			var year = currentDate.getFullYear();
			var month = currentDate.getMonth() + 1; // Month is zero-based, so we add 1
			var day = currentDate.getDate();
			var str = year + "-" + month + "-" + day;
			return str;
		}
		
		document.getElementById('downloadCSV').addEventListener('click', async function() {
			try {
				var tableName = document.getElementById('view_tablename').value;
				const csvResponse = await fetch('api/DownloadOptimalDataWarehouse.php?format=csv&tableName='+tableName);
				const csvBlob = await csvResponse.blob();
				downloadFile(csvBlob, 'Uttar_Pradesh_Warehouse_' + getDateString() + '.csv');
			} catch (error) {
				console.error('Error downloading CSV file:', error);
			}
		});

		// Event listener for downloading XLSX
		document.getElementById('downloadXLSX').addEventListener('click', async function() {
			try {
				var tableName = document.getElementById('view_tablename').value;
				const excelResponse = await fetch('api/DownloadOptimalDataWarehouse.php?format=xlsx&tableName='+tableName);
				const excelBlob = await excelResponse.blob();
				downloadFile(excelBlob, 'Uttar_Pradesh_Warehouse_' + getDateString() + '.xlsx');
			} catch (error) {
				console.error('Error downloading XLSX file:', error);
			}
		});

		// Event listener for downloading PDF
		document.getElementById('downloadPDF').addEventListener('click', async function() {
			try {
				var tableName = document.getElementById('view_tablename').value;	
				const pdfResponse = await fetch('api/DownloadOptimalDataWarehouse.php?format=pdf&tableName='+tableName);
				const pdfBlob = await pdfResponse.blob();

				const url = window.URL.createObjectURL(pdfBlob);
				const link = document.createElement('a');
				link.href = url;
				link.download = 'Uttar_Pradesh_Warehouse_' + getDateString() + '.pdf';
				link.click();
				window.URL.revokeObjectURL(url);
			} catch (error) {
				console.error('Error downloading PDF file:', error);
			}
		});
		
		// Functions for file download and PDF generation (similar to previous code)
		function downloadFile(blob, fileName) {
			const url = window.URL.createObjectURL(blob);
			const link = document.createElement('a');
			link.href = url;
			link.download = fileName;
			link.click();
			window.URL.revokeObjectURL(url);
		}


		</script>
    </body>
</html>
