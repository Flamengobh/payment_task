<?php
require __DIR__ . '/bootstrap.php';
header('Content-Type: application/json');

$id = (int)($_GET['id'] ?? 0);

echo json_encode(['id' => $id]);