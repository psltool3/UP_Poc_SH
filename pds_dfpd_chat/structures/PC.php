<?php

class PC {
    public $district;
    public $name;
    public $id;
    public $pctype;
    public $type;
    public $latitude;
    public $longitude;
    public $mota;
    public $patla;
    public $saran;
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

    public function getMota() {
        return $this->mota;
    }

    public function getPatla() {
        return $this->patla;
    }

    public function getSaran() {
        return $this->saran;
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

    public function setMota($mota) {
        $this->mota = $mota;
    }

    public function setPatla($patla) {
        $this->patla = $patla;
    }

    public function setSaran($saran) {
        $this->saran = $saran;
    }
	
	public function setUniqueid($uniqueid) {
        $this->uniqueid = $uniqueid;
    }
	
	public function setActive($active) {
        $this->active = $active;
    }
	
	function insert(PC $pc){
        return "INSERT INTO pc (district, name, id, latitude, longitude, mota, patla, saran, uniqueid, active) VALUES (?,?,?,?,?,?,?,?,?,?)";
    }

    function delete(PC $pc){
        return "DELETE FROM pc WHERE uniqueid=?";
    }
	
	function deleteall(PC $pc){
        return "DELETE FROM pc WHERE 1";
    }
	
	function logname(PC $pc){

        return "SELECT name FROM pc WHERE uniqueid=?";

    }
	
	function check(PC $pc){
        return "SELECT * FROM pc WHERE uniqueid=?";
    }
	
	function checkInsert(PC $pc){
        return "SELECT * FROM pc WHERE LOWER(id)=LOWER(?)";
    }
	
	function checkEdit(PC $pc){
        return "SELECT * FROM pc WHERE LOWER(id)=LOWER(?)";
    }

    function update(PC $pc){
      return  "UPDATE pc SET district = ?,name = ?,id = ?,latitude = ?,longitude = ?,mota = ?,patla = ?,saran = ?,active = ? WHERE uniqueid = ?";
    }
	
	function updateEdit(PC $pc){
      return  "UPDATE pc SET district = ?,name = ?,latitude = ?,longitude = ?,mota = ?,patla = ?,saran = ?,active = ? WHERE id = ?";
    }
}

?>
