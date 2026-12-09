<?php
require('../util/Connection.php');
require('../util/SessionFunction.php');
if (!SessionCheck()) { http_response_code(403); exit('Unauthorized access.'); }


$district = $_POST['district'];

$query = "SELECT * FROM fps WHERE district='$district'";
$result = mysqli_query($con,$query);
$numrows = mysqli_num_rows($result);

$data = null;

while($row = mysqli_fetch_assoc($result)){
	$data[] = $row;
}

$resultarray = [];
if($data==null){
	$data = array();
}
$resultarray["data"] = $data;
echo json_encode($resultarray);
?>
