<?php
// api/get_projects.php
header('Content-Type: application/json; charset=utf-8');
require_once '../db_connect.php';

$q = $conn->query("SELECT id,name FROM projects ORDER BY id DESC");
$out = [];
while($r = $q->fetch_assoc()) $out[] = $r;
echo json_encode($out);
