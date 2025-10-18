<?php
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db_connect.php';

$message_template = $_POST['message'] ?? '';
if(!$message_template){ echo "No message"; exit; }

// Find unpaid users
$sql = "
SELECT r.id, r.name, r.phone, r.promised_amount,
  (COALESCE((SELECT SUM(amount) FROM payments p WHERE p.phone=r.phone),0)
   + COALESCE((SELECT SUM(amount) FROM manual_payments m WHERE m.phone=r.phone),0)) as paid
FROM registered_users r
HAVING (promised_amount - paid) > 0
";
$res = $conn->query($sql);
$toSend = [];
while($row = $res->fetch_assoc()){
    $due = $row['promised_amount'] - $row['paid'];
    $msg = str_replace(['{name}','{due}'], [ $row['name'], number_format($due,2) ], $message_template);
    $toSend[] = ['phone'=>$row['phone'],'message'=>$msg];
}

// Example with Twilio (composer library required). Here is a direct simple curl example to Twilio REST API.
// IMPORTANT: fill these with your credentials
$TW_SID = 'TWILIO_SID';
$TW_TOKEN = 'TWILIO_TOKEN';
$TW_FROM = '+1XXXXXXXXX';

foreach($toSend as $item){
    $phone = $item['phone'];
    $msg = $item['message'];

    // Format number as needed by provider
    $post = http_build_query([
        'From' => $TW_FROM,
        'To' => $phone,
        'Body' => $msg
    ]);

    $url = "https://api.twilio.com/2010-04-01/Accounts/{$TW_SID}/Messages.json";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    curl_setopt($ch, CURLOPT_USERPWD, $TW_SID . ':' . $TW_TOKEN);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $resp = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    // For production check $httpCode and $resp. Save logs if needed.
}

// finished
header('Location: dashboard.php?msg=sent');
