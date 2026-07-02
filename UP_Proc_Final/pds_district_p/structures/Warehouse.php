<?php

class Warehouse
{
    public $district;
    public $name;
    public $id;
    public $warehousetype;
    public $type;
    public $latitude;
    public $longitude;
    public $raw_rice;
    public $parboiled_rice;
    public $storage_rice;
    public $storage_parboiled_rice;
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

    public function getWarehousetype()
    {
        return $this->warehousetype;
    }

    public function getType()
    {
        return $this->type;
    }

    public function getLatitude()
    {
        return $this->latitude;
    }

    public function getLongitude()
    {
        return $this->longitude;
    }

    public function getRawRice()
    {
        return $this->raw_rice;
    }

    public function getParboiledRice()
    {
        return $this->parboiled_rice;
    }

    public function getStorageRice()
    {
        return $this->storage_rice;
    }

    public function getStorageParboiledRice()
    {
        return $this->storage_parboiled_rice;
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

    public function setWarehousetype($warehousetype)
    {
        $this->warehousetype = $warehousetype;
    }

    public function setType($type)
    {
        $this->type = $type;
    }

    public function setLatitude($latitude)
    {
        $this->latitude = $latitude;
    }

    public function setLongitude($longitude)
    {
        $this->longitude = $longitude;
    }

    public function setRawRice($raw_rice)
    {
        $this->raw_rice = $raw_rice;
    }

    public function setParboiledRice($parboiled_rice)
    {
        $this->parboiled_rice = $parboiled_rice;
    }

    public function setStorageRice($storage_rice)
    {
        $this->storage_rice = $storage_rice;
    }

    public function setStorageParboiledRice($storage_parboiled_rice)
    {
        $this->storage_parboiled_rice = $storage_parboiled_rice;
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
        return "INSERT INTO warehouse (district, name, id, warehousetype, type, latitude, longitude, raw_rice, parboiled_rice, storage_rice, storage_parboiled_rice, uniqueid, active) VALUES ('" . $warehouse->getDistrict() . "','" . $warehouse->getName() . "','" . $warehouse->getId() . "','" . $warehouse->getWarehousetype() . "','" . $warehouse->getType() . "','" . $warehouse->getLatitude() . "','" . $warehouse->getLongitude() . "','" . $warehouse->getRawRice() . "','" . $warehouse->getParboiledRice() . "','" . $warehouse->getStorageRice() . "','" . $warehouse->getStorageParboiledRice() . "','" . $warehouse->getUniqueid() . "','" . $warehouse->getActive() . "')";
    }

    function delete(Warehouse $warehouse)
    {
        return "DELETE FROM warehouse WHERE uniqueid='" . $warehouse->getUniqueid() . "'";
    }

    function deleteall(Warehouse $warehouse)
    {
        return "DELETE FROM warehouse WHERE 1";
    }

    function deletealldistrict(Warehouse $warehouse, $district)
    {
        return "DELETE FROM warehouse WHERE LOWER(district)=LOWER('" . $district . "')";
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
        return "SELECT * FROM warehouse WHERE LOWER(id)=LOWER('" . $warehouse->getId() . "')";
    }

    function checkEdit(Warehouse $warehouse)
    {
        return "SELECT * FROM warehouse WHERE LOWER(id)=LOWER('" . $warehouse->getId() . "')";
    }

    function update(Warehouse $warehouse)
    {
        return "UPDATE warehouse SET district = '" . $warehouse->getDistrict() . "',name = '" . $warehouse->getName() . "',id = '" . $warehouse->getId() . "',warehousetype = '" . $warehouse->getWarehousetype() . "',type = '" . $warehouse->getType() . "',latitude = '" . $warehouse->getLatitude() . "',longitude = '" . $warehouse->getLongitude() . "',raw_rice = '" . $warehouse->getRawRice() . "',parboiled_rice = '" . $warehouse->getParboiledRice() . "',storage_rice = '" . $warehouse->getStorageRice() . "',storage_parboiled_rice = '" . $warehouse->getStorageParboiledRice() . "',active = '" . $warehouse->getActive() . "' WHERE uniqueid = '" . $warehouse->getUniqueid() . "'";
    }

    function updateEdit(Warehouse $warehouse)
    {
        return "UPDATE warehouse SET district = '" . $warehouse->getDistrict() . "',name = '" . $warehouse->getName() . "',warehousetype = '" . $warehouse->getWarehousetype() . "',type = '" . $warehouse->getType() . "',latitude = '" . $warehouse->getLatitude() . "',longitude = '" . $warehouse->getLongitude() . "',raw_rice = '" . $warehouse->getRawRice() . "',parboiled_rice = '" . $warehouse->getParboiledRice() . "',storage_rice = '" . $warehouse->getStorageRice() . "',storage_parboiled_rice = '" . $warehouse->getStorageParboiledRice() . "',active = '" . $warehouse->getActive() . "' WHERE id = '" . $warehouse->getId() . "'";
    }
}

?>