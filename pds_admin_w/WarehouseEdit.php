<?php
require('util/Connection.php');
require('util/SessionCheck.php');
require('Header.php');
require('structures/Warehouse.php');

$Warehouse = new Warehouse;
if (isset($_POST['uid'])) {
    $Warehouse->setUniqueid($_POST['uid']);
} else if (isset($_GET['id'])) {
    $Warehouse->setUniqueid($_GET['id']);
}
$uid = $Warehouse->getUniqueid();
$row = null;
$stmt = mysqli_prepare($con, "SELECT * FROM warehouse WHERE uniqueid=?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $uid);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result) {
        $row = mysqli_fetch_array($result);
    }
    mysqli_stmt_close($stmt);
}

if (!$row) {
    echo "Error: Warehouse not found.";
    exit();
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

<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="Warehouse.php">Home</a></li>
    <li class="active">Warehouse Edit</li>
</ul>
<!-- END BREADCRUMB -->


<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">

    <div class="row">
        <div class="col-md-12">

            <form action="api/WarehouseEdit.php" method="POST" class="form-horizontal" enctype="multipart/form-data">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <p>Fill this form to edit warehouse.</p>
                    </div>

                    <div class="panel-body">

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Name of Warehouse*</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                            <input type="text" class="form-control" id="name" name="name"
                                                value="<?php echo $row['name']; ?>" required />
                                        </div>
                                        <span class="help-block">Warehouse Name</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Revenue District*</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                            <input type="text" class="form-control" id="agency_name" name="agency_name"
                                                value="<?php echo $row['agency_name']; ?>" required />
                                        </div>
                                        <span class="help-block">Revenue District</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Latitude of Warehouse*</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                            <input type="text" class="form-control" id="latitude" name="latitude"
                                                value="<?php echo $row['latitude']; ?>" required />
                                        </div>
                                        <span class="help-block">Latitude of Warehouse</span>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label class="col-md-3 control-label">District*</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span
                                                    class="fa fa-arrow-down"></span></span>
                                            <select class="form-control " id="district" name="district">
                                                <option value="<?php echo $row['district']; ?>"><?php echo $row['district']; ?>
                                                </option>
                                            </select>
                                        </div>
                                        <span class="help-block">District</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Warehouse Id*</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                            <input type="text" class="form-control" id="id" name="id"
                                                value="<?php echo $row['id']; ?>" required />
                                        </div>
                                        <span class="help-block">Warehouse ID</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Type of Warehouse ( Covered, Pinth)</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span
                                                    class="fa fa-arrow-down"></span></span>
                                            <select class="form-control" id="warehousetype" name="warehousetype">
                                                <option value="Covered" <?php if ($row['warehousetype'] == 'Covered')
                                                    echo 'selected'; ?>>Covered</option>
                                                <option value="Pinth" <?php if ($row['warehousetype'] == 'Pinth')
                                                    echo 'selected'; ?>>Pinth</option>
                                            </select>
                                        </div>
                                        <span class="help-block">Type of Warehouse</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Longitude of Warehouse*</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                            <input type="text" class="form-control" id="longitude" name="longitude"
                                                value="<?php echo $row['longitude']; ?>" required />
                                        </div>
                                        <span class="help-block">Longitude of Warehouse</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 control-label">Warehouse Capacity (MT)*</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-info"></span></span>
                                            <input type="number" step="any" min="0" class="form-control" id="Warehouse_Capacity_Available" name="Warehouse_Capacity_Available" 
                                                value="<?php echo $row['Warehouse_Capacity_Available']; ?>" required />
                                        </div>
                                        <span class="help-block">Warehouse Capacity(Qtl)</span>
                                    </div>
                                </div>

                                <input type="hidden" id="uniqueid" name="uniqueid"
                                    value="<?php echo $row['uniqueid']; ?>" />
                                <input type="hidden" id="active" name="active" value="<?php echo $row['active']; ?>" />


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
                                        <input type="text" class="form-control" id="username" name="username"
                                            required />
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
                                        <input type="password" class="form-control" id="password" name="password"
                                            required />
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
<?php require('DistrictAutocomplete.php'); ?>

<script>
    function showPopup() {

        var name = document.getElementById('name').value;
        var latitude = document.getElementById('latitude').value;
        var longitude = document.getElementById('longitude').value;
        var id = document.getElementById('id').value;
        var district = document.getElementById('district').value;
        var warehousetype = document.getElementById('warehousetype').value;
        var agency_name = document.getElementById('agency_name').value;
        var Warehouse_Capacity_Available = document.getElementById('Warehouse_Capacity_Available').value;

        if (name === '' || latitude === '' || longitude === '' || id === '' || district === '' || warehousetype === '' || agency_name === '' || Warehouse_Capacity_Available === '') {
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

        var capVal = parseFloat(Warehouse_Capacity_Available);
        if (isNaN(capVal) || capVal < 0) {
            alert('Warehouse Capacity must not be negative');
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