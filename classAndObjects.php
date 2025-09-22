<?php
class ThemeParkRides {
    public  $id,
            $name,
            $rideNumber,
            $category,
            $img;

    public function __construct($id, $name, $rideNumber, $category, $img) {
        $this->id = $id;
        $this->name = $name;
        $this->rideNumber = $rideNumber;
        $this->category = $category;
        $this->img = $img;
    }

    public function showData() {
        echo "ID: " . $this->id . "<br>";
        echo "Ride name: " . $this->name ."<br>";
        echo "Ride number: " . $this->rideNumber ."<br>";
        echo "Category: " . $this->category ."<br>";
        echo "Photo: " . $this->img ."<br><hr>";
    }

    // Getter and Setter methods
    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }

    public function getRideNumber() {
        return $this->rideNumber;
    }

    public function getCategory() {
        return $this->category;
    }

    public function getImage() {
        return $this->img;
    }    
}

class SpecialThemeParkRides extends ThemeParkRides {
    public $specialFeature;

    public function __construct($id, $name, $rideNumber, $category, $img, $specialFeature) {
        parent::__construct($id, $name, $rideNumber, $category, $img);
        $this->specialFeature = $specialFeature;
    }

    public function showData() {
        parent::showData();
        echo "Special Feature(s): $this->specialFeature <br><hr>";
    }

}

class ThemePark {
    public ThemeParkRides $attractionRide;
    public $parkName;

    public function __construct($parkName, ThemeParkRides $attractionRide) {
        $this->parkName = $parkName;
        $this->attractionRide = $attractionRide;
    }

    public function showPark() {
        echo "Theme Park: $this->parkName <br>";
        echo "Rides: ";
        $this->attractionRide->showData();
    }
}

//Create new theme park ride object
$ride1 = new ThemeParkRides(1, "Isle of Tims Ride", "RC01", "Roller Coaster", "timsTrain.jpg");

$park1 = new ThemePark("Balan Wonderworld", $ride1);
$park1->showPark();

$ride2 = new SpecialThemeParkRides(2, "Giant Cheese Mouse", "RC02", "Roller Coaster", "ironGiant.jpg", "Holographic Giant Mouse");
$ride2->showData();
// $ride1->id = 1;
// $ride1->name = "Laddie Birds";
// $ride1->rideNumber = "RC01";
// $ride1->category = "Roller Coaster";
// $ride1->img = "laddieBirds.jpg";

// $ride2 = new ThemeParkRides(2, "Giant Cheese Mouse", "RC02", "Roller Coaster", ".jpg");
// $ride2->id = 2;
// $ride2->name = "Iron Giant";
// $ride2->rideNumber = "RC02";
// $ride2->category = "Roller Coaster";
// $ride2->img = "ironGiant.jpg";
?>