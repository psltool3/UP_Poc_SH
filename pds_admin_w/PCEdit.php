<?php
require('util/Connection.php');
require('util/SessionCheck.php');
require('Header.php');

$state = "";
$district = "";
$name = "";
$id = "";
$latitude = "";
$longitude = "";
$paddy = "";
$active = "";
$agency_name = "";

if(isset($_POST["uid"])){
	$uniqueid = $_POST["uid"];
	$stmt_ui = mysqli_prepare($con, "SELECT * FROM pc1 WHERE uniqueid=?");
	mysqli_stmt_bind_param($stmt_ui, "s", $uniqueid);
	mysqli_stmt_execute($stmt_ui);
	$result = mysqli_stmt_get_result($stmt_ui);
	$numrows = mysqli_num_rows($result);
	if($numrows!=0){
		$row = mysqli_fetch_assoc($result);
		$district = $row['PC_District'];
		$name = $row['PC_Name'];
		$id = $row['PC_ID'];
		$latitude = $row['PC_Lat'];
		$longitude = $row['PC_Long'];
		$paddy = $row['PC_Paddy'];
		$active = $row['active'];
        $agency_name = $row['Agency_Name'];
	}
	else{
		header("Location:PC.php");
	}
}
else{
	header("Location:PC.php");
}

?>

<script src="crypto-js/crypto-js.js"></script>
<script src="js/Encryption.js"></script>

<script>
	function verifyCaptcha() {
		var readableString = document.getElementById("password").value;
		var nonceValue = "nonce_value";
		let encryption = new Encryption();
		var encrypted = encryption.encrypt(readableString, nonceValue);
		document.getElementById("password").value = encrypted;
	}
</script>

<script>
	function setSelectedValue(obj_value,valueToSet) {
		var obj = document.getElementById(obj_value);
		for (var i = 0; i < obj.options.length; i++) {
			if (obj.options[i].value== valueToSet) {
				obj.options[i].selected = true;
				return;
			}
		}
	}

	function setSelectedValue1(obj_value,valueToSet) {
		valueToSet = valueToSet.substring(0, valueToSet.length - 1);
		var obj = document.getElementById(obj_value);
		for (var i = 0; i < obj.options.length; i++) {
			if (obj.options[i].text== valueToSet) {
				obj.options[i].selected = true;
				return;
			}
		}
	}
</script>
                <!-- START BREADCRUMB -->
                <ul class="breadcrumb">
                    <li><a href="PC.php">Home</a></li>
                    <li class="active">PC Edit</li>
                </ul>
                <!-- END BREADCRUMB -->


				<!-- PAGE CONTENT WRAPPER -->
                 <div class="page-content-wrap">

                    <div class="row">
                        <div class="col-md-12">

                            <form action="api/PCEdit.php" method="POST" class="form-horizontal" enctype = "multipart/form-data">
                            <div class="panel panel-default">
                               <div class="panel-body">
                                    <p>Fill this form to edit PC.</p>
                                </div>

                             <div class="panel-body">

                                    <div class="row">

                                        <div class="col-md-6">
											
											<div class="form-group">
                                                <label class="col-md-3 control-label">PC_Name*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                        <input type="text" class="form-control" id="name" name="name" value="<?php echo $name ?>" required />
                                                    </div>
                                                    <span class="help-block">PC_Name</span>
                                                </div>
                                            </div>
											
											<input type="hidden" id="uniqueid" name="uniqueid" value="<?php  echo $_POST["uid"] ?>" />
											<input type="hidden" id="active" name="active" value="<?php  echo $active ?>" />
											
											
											
											<div class="form-group">
                                                <label class="col-md-3 control-label">PC_Latitude*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                        <input type="text" class="form-control" id="latitude" name="latitude" value="<?php echo $latitude ?>" required />
                                                    </div>
                                                    <span class="help-block">PC_Latitude</span>
                                                </div>
                                            </div>
											
											<div class="form-group">
                                                <label class="col-md-3 control-label">Paddy Procurement*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                        <input type="text" class="form-control" id="paddy" name="paddy" value="<?php echo $paddy ?>" required />
                                                    </div>
                                                    <span class="help-block">Paddy Procurement(Qtl)</span>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-md-3 control-label">Revenue_District*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                        <input type="text" class="form-control" id="agency_name" name="agency_name" value="<?php echo $agency_name ?>" required />
                                                    </div>
                                                    <span class="help-block">Revenue_District</span>
                                                </div>
                                            </div>
											
                                        </div>
                                        <div class="col-md-6">
										
											<div class="form-group">
                                                <label class="col-md-3 control-label">PC_District*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
													   <span class="input-group-addon"><span class="fa fa-arrow-down"></span></span>
                                                    <select class="form-control" id="district" name="district">
                                                    </select>
													</div>
                                                    <span class="help-block">PC_District</span>
                                                </div>
                                            </div>
										
											<div class="form-group">
                                                <label class="col-md-3 control-label">PC_ID*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                       <input type="text" class="form-control" id="id" name="id" value="<?php echo $id ?>" style="color: black; font-weight: bold;" readonly required />
                                                    </div>
                                                    <span class="help-block">PC_ID</span>
                                                </div>
                                            </div>
											
											
											
											<div class="form-group">
                                                <label class="col-md-3 control-label">PC_Longitude*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                        <input type="text" class="form-control" id="longitude" name="longitude" value="<?php echo $longitude ?>" required />
                                                    </div>
                                                    <span class="help-block">PC_Longitude</span>
                                                </div>
                                            </div>

										   
                                        </div>

                                    </div>

                                </div>
                                <div class="panel-footer">
                                    <button class="btn btn-primary pull-right" onclick="showPopup()" type="button">Submit</button>
                                </div>
								<div id="popup" class="popup">
										<a class="close" onclick="hidePopup()" style="font-size:25px">×</a>
										</br></br>
										
										<div class="col-md-6">
										
											<div class="form-group">
                                                <label class="col-md-3 control-label">Username*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                        <input type="text" class="form-control" id="username" name="username" required />
                                                    </div>
                                                    <span class="help-block">Username</span>
                                                </div>
                                            </div>
											
											
                                        </div>
                                        <div class="col-md-6">
										
										
											<div class="form-group">
                                                <label class="col-md-3 control-label">Password*</label>
                                                <div class="col-md-9">
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                                        <input type="password" class="form-control" id="password" name="password" required />
                                                    </div>
                                                    <span class="help-block">Password</span>
                                                </div>
                                            </div>
											
											
                                        </div>
										
										<center><button class="btn btn-primary" onclick="verifyCaptcha()">Verify</button></center>
								</div>
                            </div>
                            </form>

                        </div>
                    </div>
					</br></br></br></br></br></br></br></br></br></br></br></br></br></br></br></br></br></br></br>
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
		<?php
			require('DistrictAutocomplete.php');
			
			echo "<span class=\"selected-value-init\" data-target=\"district\" data-value=\"" . htmlspecialchars((string)$district, ENT_QUOTES, 'UTF-8') . "\" style=\"display:none\"></span>";
			?><script>(function(){var items=document.getElementsByClassName('selected-value-init');for(var i=0;i<items.length;i++){setSelectedValue(items[i].getAttribute('data-target'),items[i].getAttribute('data-value'));}})();</script><?php
		?>
		
		<script>
		function showPopup() {
            
			var name = document.getElementById('name').value;
			var latitude = document.getElementById('latitude').value;
            var longitude = document.getElementById('longitude').value;
			var id = document.getElementById('id').value;
			var paddy = document.getElementById('paddy').value;
            var district = document.getElementById('district').value;
            var agency_name = document.getElementById('agency_name').value;

            if (name === '' || latitude === '' || longitude === '' || id === '' || paddy === '' || district === '' || agency_name === '') {
                alert('Please enter all fields');
                return false;
            }

            var latVal = parseFloat(latitude);
            if (isNaN(latVal) || latVal <= 0 || latVal >= 45) {
                alert('Latitude must be greater than 0 and less than 45');
                return false;
            }

            var longVal = parseFloat(longitude);
            if (isNaN(longVal) || longVal <= 65) {
                alert('Longitude must be greater than 65');
                return false;
            }

            var paddyVal = parseFloat(paddy);
            if (isNaN(paddyVal) || paddyVal < 0) {
                alert('Paddy procurement must not be negative');
                return false;
            }

            document.getElementById('popup').style.display = 'block';
        }
		
		function hidePopup() {
            document.getElementById('popup').style.display = 'none';
        }
		
		</script>

    </body>
</html>
