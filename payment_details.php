<?php
require __DIR__ . '/bootstrap.php';
header('Content-Type: application/json');

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT p.*, c.name , c.email, c.mobile FROM payments p
JOIN customers c ON c.customer_id = p.customer_id WHERE p.payment_id = ?');
$stmt->execute([$id]);
$payment = $stmt->fetch();
if (!$payment) {
    echo json_encode(['ok' => false, 'message' => 'Not found']);
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM transactions WHERE payment_id = ? ORDER BY transaction_id DESC');
$stmt->execute([$id]);
$transactions = $stmt->fetchAll();

$apiResult = getPayment($payment['gateway_payment_id']);

$gateway = null;
if (($apiResult['status'] ?? 0) == 1) {
    $gateway = $apiResult['data'];
}

echo json_encode(['ok' => true, 'db' => ['payment' => $payment, 'transactions' => $transactions], 'gateway' => $gateway]);