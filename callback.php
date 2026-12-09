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
    $trans= $result['data']['transaction']?? null;
    $tran = $trans? end($trans) : null;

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
$stmt= $pdo->prepare(' SELECT * FROM payments WHERE gateway_payment_id=?');
$stmt ->execute([$gatewayId]);
$payment= $stmt->fetch();
$stmt = $pdo->prepare('SELECT * FROM transactions WHERE payment_id = ? ORDER BY transaction_id DESC LIMIT 1');
$stmt ->execute([$payment['payment_id']]);
$dbTran= $stmt->fetch();

?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Payment Result</title></head>
<body>
  <h1> Payment Details</h1>
  <p>Code: <?= htmlspecialchars($payment['code']) ?></p>
  <p>Amount: <?= htmlspecialchars($payment['amount'] . ' ' . $payment['currency']) ?> </p>
  <p>Status: <?= htmlspecialchars($payment['status']) ?></p>

  <?php if ($dbTran): ?>
   <p>Message: <?= htmlspecialchars($dbTran['response_message']) ?></p>
   <p>RRN: <?= htmlspecialchars($dbTran['rrn']?? '') ?></p>
   <p>Authorization Code: <?= htmlspecialchars($dbTran['authorization_code']?? '') ?></p>
   <p>Card: <?= htmlspecialchars('**** **** **** '.$dbTran['card_last_digits']) ?></p>
   <p>Payment Date: <?= htmlspecialchars($dbTran['payment_date']) ?></p>
<?php else: ?>
   <p>No transaction details available.</p>
<?php endif; ?>

</body>
</html>