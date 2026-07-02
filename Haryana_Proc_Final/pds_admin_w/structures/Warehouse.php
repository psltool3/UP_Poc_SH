<?php

class Warehouse
{
    public $district;
    public $name;
    public $id;
    public $agency_name;
    public $warehousetype;
    public $latitude;
    public $longitude;
    public $Warehouse_Capacity_Available;
    public $uniqueid;
    public $active;

    // Getter methods

    public function getDistrict()
    {
        return $this->district;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAgencyName()
    {
        return $this->agency_name;
    }

    public function getWarehousetype()
    {
        return $this->warehousetype;
    }

    public function getLatitude()
    {
        return $this->latitude;
    }

    public function getLongitude()
    {
        return $this->longitude;
    }

    public function getWarehouseCapacityAvailable()
    {
        return $this->Warehouse_Capacity_Available;
    }

    public function getUniqueid()
    {
        return $this->uniqueid;
    }

    public function getActive()
    {
        return $this->active;
    }


    // Setter methods

    public function setDistrict($district)
    {
        $this->district = $district;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setAgencyName($agency_name)
    {
        $this->agency_name = $agency_name;
    }

    public function setWarehousetype($warehousetype)
    {
        $this->warehousetype = $warehousetype;
    }

    public function setLatitude($latitude)
    {
        $this->latitude = $latitude;
    }

    public function setLongitude($longitude)
    {
        $this->longitude = $longitude;
    }

    public function setWarehouseCapacityAvailable($Warehouse_Capacity_Available)
    {
        $this->Warehouse_Capacity_Available = $Warehouse_Capacity_Available;
    }

    public function setUniqueid($uniqueid)
    {
        $this->uniqueid = $uniqueid;
    }

    public function setActive($active)
    {
        $this->active = $active;
    }

    function insert(Warehouse $warehouse)
    {
        return "INSERT INTO warehouse (district, name, id, agency_name, warehousetype, latitude, longitude, Warehouse_Capacity_Available, uniqueid, active) VALUES ('" . $warehouse->getDistrict() . "','" . $warehouse->getName() . "','" . $warehouse->getId() . "','" . $warehouse->getAgencyName() . "','" . $warehouse->getWarehousetype() . "','" . $warehouse->getLatitude() . "','" . $warehouse->getLongitude() . "','" . $warehouse->getWarehouseCapacityAvailable() . "','" . $warehouse->getUniqueid() . "','" . $warehouse->getActive() . "')";
    }

    function delete(Warehouse $warehouse)
    {
        return "DELETE FROM warehouse WHERE uniqueid='" . $warehouse->getUniqueid() . "'";
    }

    function deleteall(Warehouse $warehouse)
    {
        return "DELETE FROM warehouse WHERE 1";
    }

    function logname(Warehouse $warehouse)
    {
        return "SELECT name FROM warehouse WHERE uniqueid='" . $warehouse->getUniqueid() . "'";
    }

    function check(Warehouse $warehouse)
    {
        return "SELECT * FROM warehouse WHERE uniqueid='" . $warehouse->getUniqueid() . "'";
    }

    function checkInsert(Warehouse $warehouse)
    {
        return "SELECT * FROM warehouse WHERE LOWER(id)=LOWER('" . $warehouse->getId() . "') AND LOWER(agency_name)=LOWER('" . $warehouse->getAgencyName() . "') AND LOWER(warehousetype)=LOWER('" . $warehouse->getWarehousetype() . "')";
    }

    function checkEdit(Warehouse $warehouse)
    {
        return "SELECT * FROM warehouse WHERE LOWER(id)=LOWER('" . $warehouse->getId() . "') AND LOWER(agency_name)=LOWER('" . $warehouse->getAgencyName() . "') AND LOWER(warehousetype)=LOWER('" . $warehouse->getWarehousetype() . "')";
    }

    function update(Warehouse $warehouse)
    {
        return "UPDATE warehouse SET district = '" . $warehouse->getDistrict() . "',name = '" . $warehouse->getName() . "',id = '" . $warehouse->getId() . "',agency_name = '" . $warehouse->getAgencyName() . "',warehousetype = '" . $warehouse->getWarehousetype() . "',latitude = '" . $warehouse->getLatitude() . "',longitude = '" . $warehouse->getLongitude() . "',Warehouse_Capacity_Available = '" . $warehouse->getWarehouseCapacityAvailable() . "',active = '" . $warehouse->getActive() . "' WHERE uniqueid = '" . $warehouse->getUniqueid() . "'";
    }

    function updateEdit(Warehouse $warehouse)
    {
        return "UPDATE warehouse SET district = '" . $warehouse->getDistrict() . "',name = '" . $warehouse->getName() . "',latitude = '" . $warehouse->getLatitude() . "',longitude = '" . $warehouse->getLongitude() . "',Warehouse_Capacity_Available = '" . $warehouse->getWarehouseCapacityAvailable() . "',active = '" . $warehouse->getActive() . "' WHERE id = '" . $warehouse->getId() . "' AND agency_name = '" . $warehouse->getAgencyName() . "' AND warehousetype = '" . $warehouse->getWarehousetype() . "'";
    }
}

?>