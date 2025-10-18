<?php
session_start();
$ADMIN_USER = 'admin';
$ADMIN_PASS = 'secret123'; // change; in production use DB + hashed password

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if($u === $ADMIN_USER && $p === $ADMIN_PASS){
        $_SESSION['admin'] = true;
        header('Location: dashboard.php'); exit;
    } else {
        $err = "Invalid credentials.";
    }
}
?>
<!doctype html><html><body>
<h2>Admin login</h2>
<?php if(!empty($err)) echo "<p style='color:red'>{$err}</p>"; ?>
<form method="post">
  <input name="username" placeholder="username"><br>
  <input name="password" placeholder="password" type="password"><br>
  <button>Login</button>
</form>
</body></html>
