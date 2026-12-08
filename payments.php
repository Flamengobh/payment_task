<?php
require __DIR__ . '/bootstrap.php';
$stmt = $pdo->query('SELECT p.payment_id, p.code, p.amount, p.currency, p.status,p.created_at, c.name
                     FROM payments p JOIN customers c ON c.customer_id = p.customer_id
                     ORDER BY p.payment_id DESC');
$payments = $stmt->fetchAll();
?>


<!DOCTYPE html><html><head><meta charset="UTF-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<title>Payments</title></head>
<body>
    <h1>Payments</h1>

<table class="table table-striped table-bordered">
  <tr>
    <th>Code</th>
    <th>Date</th>
    <th>ID</th>
    <th>Customer</th>
    <th>Amount</th>
    <th>Status</th>
    <th></th>
  </tr>
  <?php foreach ($payments as $payment): ?>
  <tr>
    
     <td><?= htmlspecialchars($payment['code']) ?></td>
    <td><?= htmlspecialchars($payment['created_at']) ?></td>
    <td><?= htmlspecialchars($payment['payment_id']) ?></td>
    <td><?= htmlspecialchars($payment['name']) ?></td>
    <td><?= htmlspecialchars($payment['amount'] . ' ' . $payment['currency']) ?></td>
    <td><?= htmlspecialchars($payment['status']) ?></td>
    <td><button class="btn btn-sm btn-primary view-btn"
            data-id="<?= htmlspecialchars($payment['payment_id']) ?>">View</button></td>
  </tr>
  <?php endforeach; ?>
</table>

<div class="modal fade" id="detailsModal" tabindex="-1">
  <div class="modal-dialog modal-lg"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Payment Details</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body" id="modalBody">Loading...</div>
  </div></div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/payments.js"></script>
  </body>