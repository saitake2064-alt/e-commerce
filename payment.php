<?php
// ===== CONFIG =====
$secret_key = "8gBm/:&EnhH.1/q"; // Test secret
$product_code = "EPAYTEST";

// ===== HELPER FUNCTION =====
function generateSignature($message, $secret) {
    return base64_encode(hash_hmac('sha256', $message, $secret, true));
}

// ===== HANDLE SUCCESS RESPONSE =====
if (isset($_GET['data'])) {
    $data = json_decode(base64_decode($_GET['data']), true);
    echo "<h2>Payment Response</h2>";
    echo "<pre>";
    print_r($data);
    echo "</pre>";

    if ($data['status'] === 'COMPLETE') {
        echo "<h3 style='color:green;'>Payment Successful ✅</h3>";
    } else {
        echo "<h3 style='color:red;'>Payment Failed ❌</h3>";
    }
    exit;
}

// ===== CREATE PAYMENT =====
$total_amount = 70;
$transaction_uuid = "TXN_" . time();

$message = "total_amount={$total_amount},transaction_uuid={$transaction_uuid},product_code={$product_code}";
$signature = generateSignature($message, $secret_key);
?>

<!DOCTYPE html>
<html>
<head>
    <title>eSewa PHP One Page</title>
</head>
<body>

<h2>Pay with eSewa (PHP One Page)</h2>

<form action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST">
    <input type="hidden" name="amount" value="<?php echo $total_amount; ?>">
    <input type="hidden" name="tax_amount" value="0">
    <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>">
    <input type="hidden" name="transaction_uuid" value="<?php echo $transaction_uuid; ?>">
    <input type="hidden" name="product_code" value="<?php echo $product_code; ?>">
    <input type="hidden" name="product_service_charge" value="0">
    <input type="hidden" name="product_delivery_charge" value="0">

    <input type="hidden" name="success_url" value="http://localhost/esewa.php">
    <input type="hidden" name="failure_url" value="http://localhost/esewa.php">

    <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
    <input type="hidden" name="signature" value="<?php echo $signature; ?>">

    <input type="text" name="amount" placeholder="Enter Your Amount">
    <button type="submit">Pay Via ESEWA</button>
</form>

</body>
</html>