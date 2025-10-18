<?php
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db_connect.php';
$name = trim($_POST['name'] ?? '');
if($name){
    $stmt = $conn->prepare("INSERT INTO projects (name) VALUES (?)");
    $stmt->bind_param('s', $name);
    $stmt->execute();
}
header('Location: dashboard.php');
