<?php
include('includes/db.php');
session_start();

if(!isset($_SESSION['customer'])) {
    header('Location: login.php');
    exit;
}

if(!isset($_GET['id'])) {
    $_SESSION['message'] = 'Invalid booking ID.';
    header('Location: my_bookings.php');
    exit;
}

$booking_id = intval($_GET['id']);
$uid = $_SESSION['customer']['customer_id'];

// Verify booking ownership
$res = mysqli_query($conn, "SELECT * FROM bookings WHERE booking_id=$booking_id AND customer_id=$uid");
if(mysqli_num_rows($res) == 0) {
    $_SESSION['message'] = 'Booking not found.';
    header('Location: my_bookings.php');
    exit;
}

// Cancel booking
mysqli_query($conn, "UPDATE bookings SET status='Cancelled' WHERE booking_id=$booking_id");
$_SESSION['message'] = 'Booking cancelled. Refund will be processed in 5-7 days.';
header('Location: my_bookings.php');
exit;
?>
