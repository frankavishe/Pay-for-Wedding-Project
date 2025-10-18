<?php
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db_connect.php';

// Handle delete
if(isset($_GET['delete'])){
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM registered_users WHERE id=$id");
  header("Location: view_users.php");
  exit;
}

// Fetch user info with payment total
$sql = "
SELECT 
  r.id, r.name, r.phone, r.promised_amount, p.name AS project,
  COALESCE(SUM(pay.amount),0) AS total_paid,
  CASE 
    WHEN COALESCE(SUM(pay.amount),0) >= r.promised_amount THEN 'Fully Paid'
    ELSE 'Pending'
  END AS status
FROM registered_users r
LEFT JOIN projects p ON r.project_id = p.id
LEFT JOIN paid_users pay ON pay.user_id = r.id
GROUP BY r.id
ORDER BY r.id DESC;
";

$res = $conn->query($sql);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registered Users</title>
<style>
  body{font-family:Arial;padding:20px;background:#f8f8f8;}
  table{border-collapse:collapse;width:100%;background:#fff;border-radius:8px;overflow:hidden;}
  th,td{border:1px solid #ddd;padding:10px;text-align:left;}
  th{background:#f3f3f3;}
  a.btn{padding:5px 10px;border-radius:5px;text-decoration:none;color:#fff;}
  .edit{background:#3b82f6;}
  .delete{background:#ef4444;}
  .status-paid{color:green;font-weight:bold;}
  .status-pending{color:orange;font-weight:bold;}
</style>
</head>
<body>
<h2>Registered Users</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Promised</th>
    <th>Total Paid</th>
    <th>Status</th>
    <th>Project</th>
    <th>Actions</th>
  </tr>
  <?php while($row = $res->fetch_assoc()): ?>
  <tr>
    <td><?=$row['id']?></td>
    <td><?=htmlspecialchars($row['name'])?></td>
    <td><?=htmlspecialchars($row['phone'])?></td>
    <td><?=number_format($row['promised_amount'],2)?></td>
    <td><?=number_format($row['total_paid'],2)?></td>
    <td class="<?=$row['status']=='Fully Paid'?'status-paid':'status-pending'?>">
      <?=$row['status']?>
    </td>
    <td><?=htmlspecialchars($row['project'])?></td>
    <td>
      <a class="btn edit" href="edit_user.php?id=<?=$row['id']?>">Edit</a>
      <a class="btn delete" href="?delete=<?=$row['id']?>" onclick="return confirm('Delete this user?')">Delete</a>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<p><a href="dashboard.php">← Back to Dashboard</a></p>
</body>
</html>
