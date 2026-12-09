<?php

class Mill {
    public $district;
    public $name;
    public $id;
    public $latitude;
    public $longitude;
    public $milling_capacity;

    public $uniqueid;
    public $active;
    public $revenue_district;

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


    public function getLatitude() {
        return $this->latitude;
    }

    public function getLongitude() {
        return $this->longitude;
    }


    public function getMillingCapacity() {
        return $this->milling_capacity;
    }

    public function getUniqueid() {
        return $this->uniqueid;
    }

    public function getActive() {
        return $this->active;
    }

    public function getRevenueDistrict() {
        return $this->revenue_district;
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


    public function setLatitude($latitude) {
        $this->latitude = $latitude;
    }

    public function setLongitude($longitude) {
        $this->longitude = $longitude;
    }


    public function setMillingCapacity($milling_capacity) {
        $this->milling_capacity = $milling_capacity;
    }

    public function setUniqueid($uniqueid) {
        $this->uniqueid = $uniqueid;
    }

    public function setActive($active) {
        $this->active = $active;
    }

    public function setRevenueDistrict($revenue_district) {
        $this->revenue_district = $revenue_district;
    }

    function insert(Mill $mill){
        return "INSERT INTO mill (district, name, id, latitude, longitude, milling_capacity, uniqueid, active, Revenue_District) VALUES (?,?,?,?,?,?,?,?,?)";
    }

    function delete(Mill $mill){
        return "DELETE FROM mill WHERE uniqueid=?";
    }

    function deleteall(Mill $mill){
        return "DELETE FROM mill WHERE 1";
    }

    function logname(Mill $mill){
        return "SELECT name FROM mill WHERE uniqueid=?";
    }

    function check(Mill $mill){
        return "SELECT * FROM mill WHERE uniqueid=?";
    }

    function checkInsert(Mill $mill){
        return "SELECT * FROM mill WHERE LOWER(id)=LOWER(?)";
    }

    function checkEdit(Mill $mill){
        return "SELECT * FROM mill WHERE LOWER(id)=LOWER(?)";
    }

    function update(Mill $mill){
        return "UPDATE mill SET district = ?,name = ?,id = ?,latitude = ?,longitude = ?,milling_capacity = ?,active = ?,Revenue_District = ? WHERE uniqueid = ?";
    }

    function updateEdit(Mill $mill){
        return "UPDATE mill SET district = ?,name = ?,latitude = ?,longitude = ?,milling_capacity = ?,active = ?,Revenue_District = ? WHERE id = ?";
    }
}

?>
