<?php

class PC {
    public $district;
    public $name;
    public $id;
    public $agencyName;
    public $pctype;
    public $type;
    public $latitude;
    public $longitude;
    public $paddy;
    public $uniqueid;
    public $active;

    // Getter methods

    public function getDistrict() {
        return $this->district;
    }

    public function getName() {
        return $this->name;
    }

    public function getId() {
        return $this->id;
    }

    public function getAgencyName() {
        return $this->agencyName;
    }

    public function getPctype() {
        return $this->pctype;
    }

    public function getType() {
        return $this->type;
    }

    public function getLatitude() {
        return $this->latitude;
    }

    public function getLongitude() {
        return $this->longitude;
    }

    public function getPaddy() {
        return $this->paddy;
    }
	
	public function getUniqueid() {
        return $this->uniqueid;
    }
	
	public function getActive() {
        return $this->active;
    }


    // Setter methods

    public function setDistrict($district) {
        $this->district = $district;
    }

    public function setName($name) {
        $this->name = $name;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setAgencyName($agencyName) {
        $this->agencyName = $agencyName;
    }

    public function setPctype($pctype) {
        $this->pctype = $pctype;
    }

    public function setType($type) {
        $this->type = $type;
    }

    public function setLatitude($latitude) {
        $this->latitude = $latitude;
    }

    public function setLongitude($longitude) {
        $this->longitude = $longitude;
    }

    public function setPaddy($paddy) {
        $this->paddy = $paddy;
    }
	
	public function setUniqueid($uniqueid) {
        $this->uniqueid = $uniqueid;
    }
	
	public function setActive($active) {
        $this->active = $active;
    }
	
	function insert(PC $pc){
        return "INSERT INTO pc1 (PC_District, PC_Name, PC_ID, Agency_Name, PC_Lat, PC_Long, PC_Paddy, uniqueid, active) VALUES ('".$pc->getDistrict()."','".$pc->getName()."','".$pc->getId()."','".$pc->getAgencyName()."','".$pc->getLatitude()."','".$pc->getLongitude()."','".$pc->getPaddy()."','".$pc->getUniqueid()."','".$pc->getActive()."')";
    }

    function delete(PC $pc){
        return "DELETE FROM pc1 WHERE uniqueid='".$pc->getUniqueid()."'";
    }
	
	function deleteall(PC $pc){
        return "DELETE FROM pc1 WHERE 1";
    }
	
	function logname(PC $pc){
        return "SELECT PC_Name as name FROM pc1 WHERE uniqueid='".$pc->getUniqueid()."'";
    }
	
	function check(PC $pc){
        return "SELECT * FROM pc1 WHERE uniqueid='".$pc->getUniqueid()."'";
    }
	
	function checkInsert(PC $pc){
        return "SELECT * FROM pc1 WHERE LOWER(PC_ID)=LOWER('".$pc->getId()."')";
    }
	
	function checkEdit(PC $pc){
        return "SELECT * FROM pc1 WHERE LOWER(PC_ID)=LOWER('".$pc->getId()."')";
    }

    function update(PC $pc){
      return  "UPDATE pc1 SET PC_District = '".$pc->getDistrict()."',PC_Name = '".$pc->getName()."',PC_ID = '".$pc->getId()."', Agency_Name = '".$pc->getAgencyName()."', PC_Lat = '".$pc->getLatitude()."',PC_Long = '".$pc->getLongitude()."',PC_Paddy = '".$pc->getPaddy()."',active = '".$pc->getActive()."' WHERE uniqueid = '".$pc->getUniqueid()."'";
    }
	
	function updateEdit(PC $pc){
      return  "UPDATE pc1 SET PC_District = '".$pc->getDistrict()."',PC_Name = '".$pc->getName()."', Agency_Name = '".$pc->getAgencyName()."', PC_Lat = '".$pc->getLatitude()."',PC_Long = '".$pc->getLongitude()."',PC_Paddy = '".$pc->getPaddy()."',active = '".$pc->getActive()."' WHERE PC_ID = '".$pc->getId()."'";
    }
}

?>
