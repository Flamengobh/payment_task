<?php
require __DIR__ . '/bootstrap.php';
header('Content-Type: application/json');
//$_POST = ['name' => 'sara', 'email' => 'sara@abc.com', 'mobile' => '36338867'];

// 1) read
$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');

// 2) verify
if ($name === '' || $mobile === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'message' => 'Please fill all fields correctly']);
    exit;
}

// 3) add if not exist
$stmt = $pdo->prepare('SELECT customer_id FROM customers WHERE email = ?');
$stmt->execute([$email]);
$customerId = $stmt->fetchColumn();

if (!$customerId) {
    $stmt = $pdo->prepare('INSERT INTO customers (name, email, mobile) VALUES (?, ?, ?)');
    $stmt->execute([$name, $email, $mobile]);
    $customerId = (int) $pdo->lastInsertId();
}

$amount  = 50;
$code = uniqid('PAY-');

// 5) initiated
$stmt = $pdo->prepare(
    'INSERT INTO payments (customer_id, code, amount, status) VALUES (?, ?, ?, ?)'
);
$stmt->execute([$customerId, $code, $amount, 'initiated']);
$paymentId = (int) $pdo->lastInsertId();

// 6) callAPI
$customer = ['customer_id' => $customerId, 'name' => $name, 'email' => $email, 'mobile' => $mobile];
$result  = createPayment($code, $amount, $customer);

// 7) result
if (($result['status'] ?? 0) == 1) {
    $payId = $result['data']['payment']['id'];
    $link  = $result['data']['payment']['link'];

    $stmt = $pdo->prepare('UPDATE payments SET gateway_payment_id = ?, payment_link = ? WHERE payment_id = ?');
    $stmt->execute([$payId, $link, $paymentId]);

    echo json_encode(['ok' => true, 'link' => $link]);
} else {
    $stmt = $pdo->prepare('UPDATE payments SET status = ? WHERE payment_id = ?');
    $stmt->execute(['failed', $paymentId]);

    error_log('Payment create failed: ' . ($result['status_code'] ?? ''));
    echo json_encode(['ok' => false, 'message' => 'Could not start the payment. Please try again.']);
}