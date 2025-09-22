<?php
class Ride {
    protected   $id,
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

    // Getter and Setter methods
    public function getId() {
        return $this->id;
    }

    public function setID($id) {
        $this->id = $id;
    }

    public function getName() {
        return $this->name;
    }

    public function setName($name) {
        if (!is_string($name)){
            throw new Exception("Name MUST be in String");
        } else {
            $this->name = $name;
        }
    }

    public function getRideNumber() {
        return $this->rideNumber;
    }

    public function setRideNumber($rideNumber) {
        if (!is_string($rideNumber)){
            throw new Exception("rideNumber MUST be in String");
        } else {
            $this->rideNumber = $rideNumber;
        }
    }

    public function getCategory() {
        return $this->category;
    }

    public function setCategory($category) {
        if (!is_string($category)){
            throw new Exception("Category MUST be in String");
        } else {
            $this->category = $category;
        }
    }

    public function getImage() {
        return $this->img;
    }
    
    public function setImage($img) {
        if (!is_string($img)){
            throw new Exception("Image filename MUST be in String");
        } else {
            $this->img = $img;
        }
    }

    public function showData() {
        echo "ID: " . $this->id . "<br>";
        echo "Ride name: " . $this->name ."<br>";
        echo "Ride number: " . $this->rideNumber ."<br>";
        echo "Category: " . $this->category ."<br>";
        echo "Photo: <br> <img src='img/{$this->img}'> <br><hr>";
    }

}
?>