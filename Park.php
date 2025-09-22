<?php
require_once "Ride.php";

class Park {
    protected Ride $attractionRide;
    protected $parkName;

    public function __construct($parkName, Ride $attractionRide) {
        $this->parkName = $parkName;
        $this->attractionRide = $attractionRide;
    }

    public function showPark() {
        echo "Theme Park: $this->parkName <br>";
        echo "Rides: ";
        $this->attractionRide->showData();
    }

    // Getter and Setter

    public function getParkName() {
        return $this->parkName;
    }

    public function setParkName($parkName) {
        if (!is_string($parkName)) {
            throw new Exception("Park name must be in String");
        } else {
            $this->parkName = $parkName;
        }
    }

    public function getATtractionRide() {
        return $this->attractionRide;
    }

    public function setAttractionRide(Ride $attractionRide) {
        $this->attractionRide = $attractionRide;
    }
}

?>