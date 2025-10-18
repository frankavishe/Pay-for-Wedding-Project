<?php
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db_connect.php';
$type = $_GET['type'] ?? 'all';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="report_'.$type.'_'.date('Ymd_His').'.csv"');

$out = fopen('php://output','w');
if($type === 'unpaid'){
    // Unpaid registered users: those whose promised_amount > sum of payments/manual payments
    $sql = "
    SELECT r.id, r.name, r.phone, r.promised_amount,
      COALESCE((SELECT SUM(amount) FROM payments p WHERE p.phone = r.phone),0) 
      + COALESCE((SELECT SUM(amount) FROM manual_payments m WHERE m.phone = r.phone),0) as paid
    FROM registered_users r
    HAVING (promised_amount - paid) > 0
    ";
    fputcsv($out,['id','name','phone','promised_amount','paid','due']);
    $res = $conn->query($sql);
    while($row = $res->fetch_assoc()){
        $due = $row['promised_amount'] - $row['paid'];
        fputcsv($out, [$row['id'],$row['name'],$row['phone'],$row['promised_amount'],$row['paid'],$due]);
    }
} else {
    // all payments
    fputcsv($out,['id','name','phone','amount','project_id','created_at','gateway_ref']);
    $res = $conn->query("SELECT * FROM payments ORDER BY created_at DESC");
    while($row = $res->fetch_assoc()){
        fputcsv($out, [$row['id'],$row['user_name'],$row['phone'],$row['amount'],$row['project_id'],$row['created_at'],$row['gateway_ref']]);
    }
}
fclose($out);
exit;
