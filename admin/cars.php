<?php
include('../includes/db.php');
session_start();
if(!isset($_SESSION['admin'])) header('Location: login.php');
// For brevity: this page lists cars and provides a simple add form
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['car_name'])) {
    $n = mysqli_real_escape_string($conn,$_POST['car_name']);
    $m = mysqli_real_escape_string($conn,$_POST['car_model']);
    $p = floatval($_POST['price']);
    $img = mysqli_real_escape_string($conn,$_POST['image']);
    mysqli_query($conn, "INSERT INTO cars (car_name,car_model,price_per_day,image_url) VALUES ('$n','$m',$p,'$img')");
    header('Location: cars.php'); exit;
}
include('../includes/header.php');
$res = mysqli_query($conn, 'SELECT * FROM cars');
?>
<h3>Manage Cars</h3>
<table class="table">
<tr><th>ID</th><th>Name</th><th>Model</th><th>Price</th><th>Image</th></tr>
<?php while($c=mysqli_fetch_assoc($res)){ ?>
<tr><td><?php echo $c['car_id']; ?></td><td><?php echo htmlspecialchars($c['car_name']); ?></td><td><?php echo htmlspecialchars($c['car_model']); ?></td><td><?php echo $c['price_per_day']; ?></td><td><img src="/car_rental_project/assets/images/<?php echo $c['image_url']; ?>" style="height:50px"></td></tr>
<?php } ?>
</table>
<h4>Add Car</h4>
<form method="post">
  <div class="mb-3"><label>Name</label><input name="car_name" class="form-control"></div>
  <div class="mb-3"><label>Model</label><input name="car_model" class="form-control"></div>
  <div class="mb-3"><label>Price</label><input name="price" class="form-control"></div>
  <div class="mb-3"><label>Image filename (in assets/images)</label><input name="image" class="form-control" value="car1.svg"></div>
  <button class="btn btn-primary">Add</button>
</form>
<?php include('../includes/footer.php'); ?>