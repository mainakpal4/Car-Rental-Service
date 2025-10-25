<?php 
include('includes/db.php'); 
include('includes/header.php');

// Start session only if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if(!isset($_SESSION['customer'])) { 
    header('Location: login.php'); 
    exit; 
}

$uid = $_SESSION['customer']['customer_id'];

// Fetch bookings for logged-in customer along with car price
$res = mysqli_query($conn, "
    SELECT b.*, c.car_name, c.price_per_day 
    FROM bookings b 
    JOIN cars c ON b.car_id=c.car_id 
    WHERE b.customer_id=$uid 
    ORDER BY b.booking_time DESC
");

// Show message if exists
if(isset($_SESSION['message'])) { 
    echo '<div class="alert alert-info">'.$_SESSION['message'].'</div>'; 
    unset($_SESSION['message']); 
}
?>

<!-- Background Video -->
<video autoplay muted loop id="bgVideo">
    <source src="assets/videos/background.mp4" type="video/mp4">
</video>

<div class="container mt-4 content">
    <h3 class="styled-text text-center mb-4">My Bookings</h3>
    
    <div class="table-responsive p-3 rounded shadow" style="background-color: rgba(0,0,0,0.85);">
        <table class="table table-hover">
            <thead>
                <tr style="color: orange; font-weight: bold;">
                    <th>ID</th>
                    <th>Car</th>
                    <th>Dates</th>
                    <th>Total Price</th>
                    <th>Booked At</th>
                    <th>Status</th>
                    <th>Transaction</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($res)) { 
                // Calculate total price
                $start = new DateTime($row['start_date']);
                $end = new DateTime($row['end_date']);
                $days = $end->diff($start)->days + 1; // include start day
                $total_price = $days * $row['price_per_day'];
            ?>
                <tr style="color: orange;">
                  <td><?php echo $row['booking_id']; ?></td>
                  <td><?php echo htmlspecialchars($row['car_name']); ?></td>
                  <td><?php echo $row['start_date'].' to '.$row['end_date']; ?></td>
                  <td>₹<?php echo $total_price; ?></td>
                  <td><?php echo $row['booking_time']; ?></td>
                  <td><?php echo $row['status']; ?></td>
                  <td><?php echo $row['transaction_id']?:'-'; ?></td>
                  <td>
                    <?php if($row['status'] == 'Pending Payment'): ?>
                        <a class="btn btn-success btn-sm" href="payment.php?id=<?php echo $row['booking_id']; ?>">
                            Pay Now
                        </a>
                    <?php elseif(!in_array($row['status'], ['Cancelled','Expired','Completed'])): ?>
                        <a class="btn btn-warning btn-sm" href="cancel_booking.php?id=<?php echo $row['booking_id']; ?>" 
                           onclick="return confirm('Are you sure you want to cancel this booking?');">Cancel</a>
                    <?php else: echo '-'; endif; ?>
                  </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- DECLINED booking info in bottom-right corner -->
<div class="alert alert-danger fixed-declined">
    If your booking is <strong>DECLINED</strong>, your payment was either not verified or not complete. Please <strong>initiate a new booking</strong>. Contact us for refund(if any)
</div>

<?php include('includes/footer.php'); ?>

<!-- CSS -->
<style>
#bgVideo {
    position: fixed;
    top:0; left:0;
    min-width:100%; min-height:100%;
    width:auto; height:auto;
    z-index:-1;
    object-fit:cover;
}
.content { 
    position: relative; 
    z-index: 1; 
}
.styled-text { 
    color: orange; 
    text-shadow:1px 1px 2px black; 
}
.table th, .table td { 
    color: orange; 
    vertical-align: middle;
}
.table-responsive {
    background-color: rgba(0,0,0,0.85);
    padding: 20px;
    border-radius: 10px;
}

/* DECLINED alert styling */
.fixed-declined {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: rgba(255,0,0,0.1);
    color: red;
    border: 1px solid red;
    padding: 12px 15px;
    border-radius: 8px;
    font-weight: 600;
    z-index: 1000;
    max-width: 300px;
}
</style>
