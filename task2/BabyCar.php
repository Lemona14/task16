<?php
class BabyCar extends Product
{
    public $age;
    public $weight;
    public $materials = [];
    public $specialTax;

    public function displayMaterials()
    {
        foreach ($this->materials as $material) {
            echo $material . " ";
        }
    }

    public function getFinalPrice()
    {
        return $this->calcPrice() + $this->specialTax;
    }
}



$car1 = new BabyCar();
$car1->name = "Tesla Kids Model";
$car1->price = 1000;
$car1->specialTax = 150;
$car1->materials = ["Plastic", "Battery", "Rubber"];


$car2 = new BabyCar();
$car2->name = "Classic Stroller";
$car2->price = 500;
$car2->specialTax = 50;
$car2->materials = ["Aluminum", "Fabric"];
