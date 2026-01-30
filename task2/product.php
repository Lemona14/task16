<?php

class Product
{
    public $name;
    public $price;
    public $description;
    public $image;

    public function uploadImage($file)
    {
        $this->image = $file;
        return "Image uploaded: " . $this->image;
    }

    public function calcPrice()
    {
        return $this->price;
    }
}
