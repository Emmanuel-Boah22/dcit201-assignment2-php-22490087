
<?php


/*
Name: Your Full Name
Student ID: Your Student ID
Question: 3 - Polymorphism
*/

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
