<?php

class Order
{
    public $id;
    public $customer;
    public $email;
    public $phone;
    public $address;
    public $created;
    public $items = [];

    public function __construct()
    {
    }
}
