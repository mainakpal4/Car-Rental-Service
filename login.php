<?php
include('includes/db.php');
session_start();

if($_SERVER['REQUEST_METHOD']=='POST') {
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $pass = mysqli_real_escape_string($conn,$_POST['password']);
    $q = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email' AND password='$pass'");
    if(mysqli_num_rows($q)==1) {
        $user = mysqli_fetch_assoc($q);
        $_SESSION['customer'] = $user;
        header('Location: index.php'); 
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}

include('includes/header.php');
?>

<!-- Background Video -->
<video autoplay muted loop id="bgVideo">
    <source src="assets/videos/background.mp4" type="video/mp4">
    Your browser does not support HTML5 video.
</video>

<div class="container mt-5 content" style="max-width:400px;">
    <h3 class="text-center mb-4" style="color:orange; text-shadow:1px 1px 2px black;">Customer Login</h3>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label>Email</label>
            <input name="email" type="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input name="password" type="password" class="form-control" required>
        </div>
        <button class="btn btn-warning w-100">Login</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>

<style>
#bgVideo {
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    object-fit: cover;
    z-index: -1;
}

.content {
    position: relative;
    z-index: 1;
    background-color: rgba(0,0,0,0.6); /* dark overlay for readability */
    padding: 20px;
    border-radius: 10px;
}

/* Force input text to be visible */
input.form-control {
    color: black;
    background-color: #fff;
}
</style>
