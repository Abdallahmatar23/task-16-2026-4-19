<?php


class Product{
    public $name;
    public $price;
    public $brand;
    public $image;
    public $description;
    public $tax = 0.1;


    public function __construct()
    {
        throw new \Exception('Not implemented');
    }

    public function getName(){
        
    }
    public function priceAfterDiscount($number,$discount){

    }

    public function getFinalPrice(){

    }
}

$p1 = new Product();

$p2 = new Product();

$p3 = new Product();