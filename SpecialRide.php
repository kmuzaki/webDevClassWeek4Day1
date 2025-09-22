<?php
require_once "Ride.php";
class SpecialRide extends Ride {
    private $specialFeature;

    public function __construct($id = null, $name = null, $rideNumber = null, $category = null, $img = null, $specialFeature = null) {
        parent::__construct($id, $name, $rideNumber, $category, $img);
        $this->specialFeature = $specialFeature;
    }

    // Getter and Setter
    public function getSpecialFeature() {
        return $this->specialFeature;
    }

    public function setSpecialFeature($specialFeature) {
        if (!is_string($specialFeature)) {
            throw new Exception("Special Feature MUST be in String");
        } else {
            $this->specialFeature = $specialFeature;
        }
    }

    public function showData() {
        parent::showData();
        echo "Special Feature(s): $this->specialFeature <br><hr>";
    }

}
?>