<?php
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db_connect.php';

// If form submitted
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $promised_amount = floatval($_POST['promised_amount']);
    $project_id = intval($_POST['project_id']);

    if($name && $phone && $promised_amount > 0 && $project_id){
        $stmt = $conn->prepare("INSERT INTO registered_users (name, phone, promised_amount, project_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssdi', $name, $phone, $promised_amount, $project_id);
        if($stmt->execute()){
            $success = "User added successfully!";
        } else {
            $error = "Database error: ".$conn->error;
        }
    } else {
        $error = "Please fill all fields correctly.";
    }
}

// Fetch list of wedding projects
$projects = [];
$res = $conn->query("SELECT id, name FROM projects ORDER BY name ASC");
while($r = $res->fetch_assoc()) $projects[] = $r;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New User</title>
<style>
  body{font-family:Arial;padding:20px;background:#f9f9f9;}
  form{background:#fff;padding:20px;border-radius:8px;max-width:400px;margin:auto;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
  input,select{width:100%;padding:8px;margin-bottom:10px;border:1px solid #ccc;border-radius:5px;}
  button{background:#2563eb;color:#fff;padding:10px 15px;border:none;border-radius:5px;cursor:pointer;}
  .msg{margin-bottom:10px;font-weight:bold;}
</style>
</head>
<body>
  <h2>Add New Registered User</h2>

  <?php if(!empty($success)) echo "<div class='msg' style='color:green;'>$success</div>"; ?>
  <?php if(!empty($error)) echo "<div class='msg' style='color:red;'>$error</div>"; ?>

  <form method="post">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Phone:</label>
    <input type="text" name="phone" placeholder="e.g. 255712345678" required>

    <label>Promised Amount:</label>
    <input type="number" name="promised_amount" step="0.01" required>

    <label>Project:</label>
    <select name="project_id" required>
      <option value="">-- Select Wedding Project --</option>
      <?php foreach($projects as $p): ?>
        <option value="<?=$p['id']?>"><?=htmlspecialchars($p['name'])?></option>
      <?php endforeach; ?>
    </select>

    <button type="submit">Add User</button>
  </form>

  <p style="text-align:center;margin-top:20px;">
    <a href="dashboard.php">← Back to Dashboard</a>
  </p>
</body>
</html>
