<?php
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db_connect.php';

$id = intval($_GET['id']);
if(!$id){ die("User ID missing."); }

// Fetch current user
$res = $conn->query("SELECT * FROM registered_users WHERE id=$id");
$user = $res->fetch_assoc();
if(!$user){ die("User not found."); }

// Fetch projects for dropdown
$projects = $conn->query("SELECT id,name FROM projects ORDER BY name");

// Handle update
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $promised_amount = $_POST['promised_amount'];
    $project_id = $_POST['project_id'];
    $stmt = $conn->prepare("UPDATE registered_users SET name=?, phone=?, promised_amount=?, project_id=? WHERE id=?");
    $stmt->bind_param('ssdii',$name,$phone,$promised_amount,$project_id,$id);
    if($stmt->execute()){
        header("Location: view_users.php");
        exit;
    } else {
        $error = "Update failed: ".$conn->error;
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit User</title>
<style>
  body{font-family:Arial;padding:20px;background:#f9f9f9;}
  form{background:#fff;padding:20px;border-radius:8px;max-width:400px;margin:auto;}
  input,select{width:100%;padding:8px;margin-bottom:10px;border:1px solid #ccc;border-radius:5px;}
  button{background:#16a34a;color:#fff;padding:10px;border:none;border-radius:5px;}
</style>
</head>
<body>
<h2>Edit Registered User</h2>

<form method="post">
  <label>Name</label>
  <input type="text" name="name" value="<?=htmlspecialchars($user['name'])?>" required>

  <label>Phone</label>
  <input type="text" name="phone" value="<?=htmlspecialchars($user['phone'])?>" required>

  <label>Promised Amount</label>
  <input type="number" step="0.01" name="promised_amount" value="<?=$user['promised_amount']?>" required>

  <label>Project</label>
  <select name="project_id" required>
    <?php while($p = $projects->fetch_assoc()): ?>
      <option value="<?=$p['id']?>" <?=$p['id']==$user['project_id']?'selected':''?>><?=$p['name']?></option>
    <?php endwhile; ?>
  </select>

  <button type="submit">Update User</button>
</form>

<p style="text-align:center;margin-top:20px;">
  <a href="view_users.php">← Back to Users</a>
</p>
</body>
</html>
