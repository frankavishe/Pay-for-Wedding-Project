<?php
// api/initiate_payment.php
header('Content-Type: application/json; charset=utf-8');
require_once '../db_connect.php';

// read input
$input = json_decode(file_get_contents('php://input'), true);
if(!$input) { echo json_encode(['success'=>false,'message'=>'Invalid input']); exit; }

$name = trim($conn->real_escape_string($input['name'] ?? ''));
$phone = trim($conn->real_escape_string($input['phone'] ?? ''));
$amount = floatval($input['amount'] ?? 0);
$project_id = intval($input['project'] ?? 0);

if(!$name || !$phone || $amount <= 0 || !$project_id) {
    echo json_encode(['success'=>false,'message'=>'Missing or invalid fields']);
    exit;
}

/*
 * HERE: integrate with real payment gateway.
 * Example: call API to initiate STK Push / mobile payment, then wait for confirmation (webhook).
 * For demo, we'll 'simulate' successful immediate payment and insert into payments table.
 */

$gateway_ref = 'SIM-'.time().'-'.rand(1000,9999);

$stmt = $conn->prepare("INSERT INTO payments (user_name, phone, amount, project_id, gateway_ref) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('ssdiss', $name, $phone, $amount, $project_id, $gateway_ref);
// note: 'ssdiss' is wrong shape; correct to 'ssis' -> change:
$stmt->close();

$stmt = $conn->prepare("INSERT INTO payments (user_name, phone, amount, project_id, gateway_ref) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('ssdis', $name, $phone, $amount, $project_id, $gateway_ref);

if($stmt->execute()){
    echo json_encode(['success'=>true,'message'=>'Payment recorded (simulated).', 'gateway_ref'=>$gateway_ref]);
} else {
    echo json_encode(['success'=>false,'message'=>'DB error: '.$conn->error]);
}
