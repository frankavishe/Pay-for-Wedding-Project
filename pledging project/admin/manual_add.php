<?php
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db_connect.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $amount = floatval($_POST['amount']);
    $project_id = intval($_POST['project_id']);
    $user_id = intval($_POST['user_id']) ?: null;
    $note = trim($_POST['note']);

    $stmt = $conn->prepare("INSERT INTO manual_payments (user_id, name, phone, amount, project_id, note) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('issdis', $user_id, $name, $phone, $amount, $project_id, $note);
    $stmt->execute();
    header('Location: dashboard.php');
    exit;
}
?>
<form method="post">
  <input name="name" placeholder="Name" required><br>
  <input name="phone" placeholder="Phone" required><br>
  <input type="number" name="amount" step="0.01" required><br>
  <input name="project_id" placeholder="Project ID" required><br>
  <textarea name="note"></textarea><br>
  <button>Save manual payment</button>
</form>
