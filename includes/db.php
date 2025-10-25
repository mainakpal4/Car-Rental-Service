

<?php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'car_rental';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die('Database connection error: ' . mysqli_connect_error());
}

// Bank account info
define('BANK_ACCOUNT', '1234567890 - Example Bank - IFSC: EXAM0001234');
?>


