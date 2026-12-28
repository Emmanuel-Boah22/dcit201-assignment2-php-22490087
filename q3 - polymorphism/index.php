
<?php



//Name:Emmanuel Boah
//Student ID: 22490087
//Question: 3 - Polymorphism


require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

echo " ONLINE CHECKOUT SYSTEM \n\n";

// Create payment objects
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),

    new CardPayment("1234567812345678"),

    new CashPayment(),

    new BankTransfer("GCB Bank")
];

// Payment amount
$amount = 200.00;

// Store total fees
$totalFees = 0.0;

// Process each payment method
echo "PAYMENT DETAILS \n";

foreach ($payments as $payment) {

    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

// Display total fees
echo "\n TOTAL TRANSACTION FEES \n";

echo "Total Fees: GHS "
    . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\n INVALID PHONE NUMBER TEST \n";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "241234567"
    );

    echo checkout($invalidPayment, $amount);

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage() . "\n";
}

