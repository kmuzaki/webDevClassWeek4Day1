<?php
require_once "Ride.php";
require_once "SpecialRide.php";
require_once "Park.php";

// Instantiate through Constructor
$ride1 = new SpecialRide(1, "Giant Cheese Mouse", "RC01", "Roller Coaster", "RCWoodMouse.png", "Holographic Giant Mouse");

// Instantiate through setters
$ride2 = new SpecialRide();
$ride2->setID(2);
$ride2->setName("Monster Kartz");
$ride2->setRideNumber("THR01");
$ride2->setCategory("Thrill Rides");
$ride2->setImage("goKarts.png");
$ride2->setSpecialFeature("200cc Go Karts");

// Put it in parks
$park1 = new Park('Diamond Heights', $ride1);
$park2 = new Park('Forest Frontiers', $ride2);

// Show parks
$park1->showPark();
$park2->showPark();
?>