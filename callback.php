<?php
require __DIR__ . '/bootstrap.php';

// 1) read
$gatewayId = trim($_GET['payment_id'] ?? '');

if ($gatewayId === '') {
    exit('Invalid payment ID');
}

//fetch payment
$stmt = $pdo->prepare('SELECT * FROM payments WHERE gateway_payment_id = ?');
$stmt->execute([$gatewayId]);
$payment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$payment) {
    exit('Payment not found');
}

$result= getPayment($gatewayId);
if (($result['status'] ?? 0) == 1) {
    $payId = $result['data']['payment']['id'];
    $status = $result['data']['payment']['status'];
    $tran= $result['data']['transaction'][0] ?? null;

    $stmt = $pdo->prepare('UPDATE payments SET status = ? WHERE gateway_payment_id = ?');
    $stmt->execute([$status, $payId]);

    if ($tran) {
    $stmt = $pdo->prepare(
        'INSERT IGNORE INTO transactions (payment_id, gateway_transaction_id, amount, currency, status, response_code, response_message, rrn, authorization_code, card_last_digits, payment_date)
         VALUES (?, ?, ?, ?,?, ?, ?, ?, ?, ?, ?)'
    );

    $stmt->execute([$payment['payment_id'], $tran['id'], $tran['amount'],
     $tran['currency'], $tran['status'], $tran['response_code'],
      $tran['response_message'], $tran['rrn'], $tran['authorization_code'], 
      $tran['card']['last_digits'], $tran['payment_date']]);
    }
} else {
    exit('Could not check the payment status. Please try again.');
}
