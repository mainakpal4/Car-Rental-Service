<?php
include('includes/db.php');
session_start();

if($_SERVER['REQUEST_METHOD']=='POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $q = "INSERT INTO customers (name,email,phone,password) VALUES ('$name','$email','$phone','$pass')";
    if(mysqli_query($conn,$q)) {
        $_SESSION['message']='Registered. Please login.';
        header('Location: login.php'); 
        exit;
    } else {
        $error = mysqli_error($conn);
    }
}

include('includes/header.php');
?>

<!-- Background Video -->
<video autoplay muted loop id="bgVideo">
    <source src="assets/videos/background.mp4" type="video/mp4">
    Your browser does not support HTML5 video.
</video>

<div class="container mt-5 content" style="max-width:450px;">
    <h3 class="text-center mb-4 styled-text">Customer Registration</h3>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label>Name</label>
            <input name="name" type="text" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input name="email" type="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input name="phone" type="text" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input name="password" type="password" class="form-control" required>
        </div>
        <button class="btn btn-warning w-100">Register</button>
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
    padding: 25px;
    border-radius: 12px;
}

/* Heading style */
.styled-text {
    color: orange;
    text-shadow: 1px 1px 2px black;
}

/* Make input text visible */
input.form-control {
    color: black; 
    background-color: #fff;
}
</style>
