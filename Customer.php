<?php

class Customer
{
    public $firstName;
    public $lastName;
    public $accounts;

    public function __construct($fName, $lName, $accounts)
    {
        $this->firstName = $fName;
        $this->lastName  = $lName;
        $this->accounts  = $accounts;
    }

    public function getFullName()
    {
        return $this->firstName . " " . $this->lastName;
    }
}
?>