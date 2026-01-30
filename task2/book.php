<?php

class Book extends Product
{
    public $publishers = [];
    public $writer;
    public $color;
    public $supplier;

    public function setPublisher($name)
    {
        $this->publishers[] = $name;
    }

    public function choosePublisher($index)
    {
        return $this->publishers[$index] ?? "Not found";
    }

    public function showAllPublishers()
    {
        return $this->publishers;
    }
}


$book1 = new Book();
$book1->name = "PHP OOP Deep Dive";
$book1->price = 150;
$book1->writer = "Ahmed Ali";
$book1->setPublisher("Madni Tech Publishing");
$book1->setPublisher("O'Reilly");


$book2 = new Book();
$book2->name = "History of Sudan";
$book2->price = 200;
$book2->writer = "Hassan Osman";
$book2->setPublisher("Khartoum Library");
