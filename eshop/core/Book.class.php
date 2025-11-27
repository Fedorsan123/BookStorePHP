<?php

class Book
{
    public $id;
    public $title;
    public $author;
    public $price;
    public $pubyear;

    public function __construct($id, $title, $author, $price, $pubyear)
    {
        $this->id      = (int)$id;
        $this->title   = $title;
        $this->author  = $author;
        $this->price   = (float)$price;
        $this->pubyear = (int)$pubyear;
    }
}
