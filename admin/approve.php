<?php
include('../includes/db.php');
session_start();
if(!isset($_SESSION['admin'])) header('Location: login.php');
if(!isset($_GET['id'])||!isset($_GET['action'])) { header('Location: dashboard.php'); exit; }
$id = intval($_GET['id']);
$action = $_GET['action'];
if($action=='approve') {
    mysqli_query($conn, "UPDATE bookings SET status='Approved' WHERE booking_id=$id");
} else {
    mysqli_query($conn, "UPDATE bookings SET status='Declined' WHERE booking_id=$id");
}
header('Location: dashboard.php');
?>