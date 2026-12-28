
<?php


//Name:Emmanuel Boah
//Student ID: 22490087
//Question: 3 - Polymorphism

require_once 'PaymentMethod.php';

function checkout(
    PaymentMethod $method,
    float $amount
): string {

    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}
