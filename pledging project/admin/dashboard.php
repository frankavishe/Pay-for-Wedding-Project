<?php
session_start();
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db_connect.php';

// Load projects summary
$projectsRes = $conn->query("SELECT p.id, p.name,
  (SELECT COUNT(*) FROM registered_users r WHERE r.project_id = p.id) as reg_count,
  (SELECT COALESCE(SUM(amount),0) FROM payments pay WHERE pay.project_id = p.id) as total_paid
  FROM projects p ORDER BY p.id DESC");

$projects = [];
while($r = $projectsRes->fetch_assoc()) $projects[] = $r;
?>
<!doctype html><html><head>
<style>
  body{font-family:Arial;padding:18px}
  table{border-collapse:collapse;width:100%}
  th,td{padding:8px;border:1px solid #ddd}
  .section{margin-bottom:24px}
</style>
</head><body>
<h1>Admin Dashboard</h1>
<a href="logout.php">Logout</a>

<div class="section">
  <h2>Create project</h2>
  <form action="create_project.php" method="post">
    <input name="name" placeholder="Project name" required>
    <button>Create</button>
  </form>
</div>

<div class="section">
  <h2>Projects</h2>
  <table>
    <tr><th>ID</th><th>Name</th><th>Registered</th><th>Total Paid</th><th>Actions</th></tr>
    <?php foreach($projects as $p): ?>
    <tr>
      <td><?=htmlspecialchars($p['id'])?></td>
      <td><?=htmlspecialchars($p['name'])?></td>
      <td><?=htmlspecialchars($p['reg_count'])?></td>
      <td><?=number_format($p['total_paid'],2)?></td>
      <td>
        <a href="view_project.php?id=<?=intval($p['id'])?>">Open</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<div class="section">
  <h2>Registered Users</h2>
  <a href="add_user.php">➕ Add New User</a> |
  <a href="view_users.php">👀 View All Users</a>
</div>


<div class="section">
  <h2>Reports</h2>
  <a href="report_generate.php?type=all">Download All Payments (CSV)</a> |
  <a href="report_generate.php?type=unpaid">Download Unpaid Users (CSV)</a>
</div>

<div class="section">
  <h2>Bulk SMS</h2>
  <form action="send_sms.php" method="post">
    <label>Message to unpaid users:</label><br>
    <textarea name="message" rows="3" cols="80">Dear {name}, you still owe {due}. Please complete payment.</textarea><br>
    <button type="submit">Send SMS to unpaid</button>
  </form>
</div>

</body></html>
