<?php
include('includes/db.php');
session_start();
if(!isset($_POST['car_id'])) { header('Location: index.php'); exit; }
$car_id = intval($_POST['car_id']);
$start = $_POST['start_date'];
$end = $_POST['end_date'];

// Simple auth: if not logged in, redirect to login and save intended action in session
if(!isset($_SESSION['customer'])) {
    $_SESSION['after_login'] = ['car_id'=>$car_id,'start'=>$start,'end'=>$end];
    header('Location: login.php');
    exit;
}

$customer_id = $_SESSION['customer']['customer_id'];

// check for overlapping bookings for same car and dates (naive check)
$q = "SELECT * FROM bookings WHERE car_id=$car_id AND status IN ('Awaiting Approval','Approved','Pending Payment') AND NOT (end_date < '$start' OR start_date > '$end')";
$r = mysqli_query($conn, $q);
if(mysqli_num_rows($r)>0) {
    $_SESSION['message'] = 'Car not available for selected dates.';
    header('Location: car_details.php?id='.$car_id);
    exit;
}

// create booking
$stmt = "INSERT INTO bookings (car_id, customer_id, start_date, end_date, status) VALUES ($car_id, $customer_id, '$start', '$end', 'Pending Payment')";
mysqli_query($conn, $stmt);
$booking_id = mysqli_insert_id($conn);

header('Location: payment.php?id='.$booking_id);
exit;
?>