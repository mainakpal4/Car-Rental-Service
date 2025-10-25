<?php
include('../includes/db.php');
session_start();
if($_SERVER['REQUEST_METHOD']=='POST') {
    $u = mysqli_real_escape_string($conn,$_POST['username']);
    $p = mysqli_real_escape_string($conn,$_POST['password']);
    $q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($q)==1) {
        $_SESSION['admin'] = mysqli_fetch_assoc($q);
        header('Location: dashboard.php'); exit;
    } else { $error='Invalid'; }
}
?>
<!doctype html><html><head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container"><h3 class="mt-4">Admin Login</h3>
<?php if(isset($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
<form method="post">
  <div class="mb-3"><label>Username</label><input name="username" class="form-control"></div>
  <div class="mb-3"><label>Password</label><input name="password" class="form-control" type="password"></div>
  <button class="btn btn-primary">Login</button>
</form></div></body></html>