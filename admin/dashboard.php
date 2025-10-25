<?php
include('../includes/db.php');
session_start();

// Redirect if not admin
if(!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Handle booking cancellation
if(isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);

    $bq = mysqli_query($conn, "SELECT * FROM bookings WHERE booking_id=$cancel_id");
    if($bq && mysqli_num_rows($bq)) {
        // Free up the car in inventory if assigned
        $booking = mysqli_fetch_assoc($bq);
        if(!empty($booking['inventory_id'])) {
            mysqli_query($conn, "UPDATE car_inventory SET status='Available' WHERE inventory_id={$booking['inventory_id']}");
        }
        // Cancel booking
        mysqli_query($conn, "UPDATE bookings SET status='Cancelled' WHERE booking_id=$cancel_id");
        $_SESSION['message'] = "Booking #$cancel_id cancelled successfully.";
    } else {
        $_SESSION['message'] = "Booking not found!";
    }
    header('Location: dashboard.php');
    exit;
}

// Include header
include('../includes/header.php');

// Fetch all bookings (with reg no if assigned)
$res = mysqli_query($conn, "
    SELECT b.*, c.car_name, c.price_per_day, ci.registration_number,
           u.name, u.email, u.phone
    FROM bookings b 
    JOIN cars c ON b.car_id=c.car_id 
    JOIN customers u ON b.customer_id=u.customer_id
    LEFT JOIN car_inventory ci ON ci.inventory_id = b.inventory_id
    ORDER BY b.booking_time DESC
");

if(!$res){
    die("SQL Error: ".mysqli_error($conn)); 
}

// Show flash message
if(isset($_SESSION['message'])) {
    echo '<div class="alert alert-info">'.$_SESSION['message'].'</div>';
    unset($_SESSION['message']);
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="styled-text">All Bookings</h3>
    <a href="?deliveries=1" class="btn btn-primary">🚚 Cars to Deliver</a>
</div>

<?php 
// Cars to Deliver Section
if(isset($_GET['deliveries'])): 
    $today = date('Y-m-d');
    $deliveries = mysqli_query($conn, "
        SELECT b.*, c.car_name, u.name, ci.registration_number, u.phone
        FROM bookings b
        JOIN cars c ON b.car_id=c.car_id
        JOIN customers u ON b.customer_id=u.customer_id
        LEFT JOIN car_inventory ci ON ci.inventory_id = b.inventory_id
        WHERE b.status='Approved' AND b.start_date >= '$today'
        ORDER BY b.start_date ASC
    ");
?>
    <div class="table-responsive p-3 mb-4 rounded shadow" style="background-color: rgba(0,0,0,0.9);">
        <h4 class="styled-text mb-3">Upcoming Deliveries</h4>
        <table class="table table-hover align-middle text-center">
            <thead>
                <tr style="color: orange; font-weight:bold;">
                    <th>ID</th>
                    <th>Car</th>
                    <th>Registration Number</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $rowIndex = 0;
            while($d = mysqli_fetch_assoc($deliveries)) { 
                $rowIndex++;
                $opacity = max(1 - ($rowIndex * 0.1), 0.5); 
            ?>
                <tr style="background: rgba(0,128,0,<?php echo $opacity; ?>); color: #fff;">
                    <td><?php echo $d['booking_id']; ?></td>
                    <td><?php echo htmlspecialchars($d['car_name']); ?></td>
                    <td><?php echo $d['registration_number'] ?: '<span class="text-danger">Not Assigned</span>'; ?></td>
                    <td><?php echo htmlspecialchars($d['name']); ?></td>
                    <td><?php echo htmlspecialchars($d['phone']); ?></td>
                    <td><?php echo $d['start_date']; ?></td>
                    <td><?php echo $d['end_date']; ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div class="table-responsive p-3 rounded shadow" style="background-color: rgba(0,0,0,0.85);">
    <table class="table table-hover align-middle text-center">
        <thead>
            <tr style="color: orange; font-weight:bold;">
                <th>ID</th>
                <th>Car</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Reg Number</th>
                <th>Dates</th>
                <th>Booked At</th>
                <th>Amount</th>
                <th>Transaction ID</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($res)) { 
            $start = new DateTime($row['start_date']);
            $end = new DateTime($row['end_date']);
            $days = $end->diff($start)->days + 1; 
            $total_amount = $days * $row['price_per_day'];

            $statusClass = "secondary";
            if($row['status']=="Approved") $statusClass = "success";
            elseif($row['status']=="Declined") $statusClass = "warning";
            elseif($row['status']=="Cancelled") $statusClass = "danger";
        ?>
            <tr style="color: orange;">
                <td><?php echo $row['booking_id']; ?></td>
                <td><?php echo htmlspecialchars($row['car_name']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo $row['registration_number'] ?: '<span class="text-danger">Not Assigned</span>'; ?></td>
                <td><?php echo $row['start_date'].' to '.$row['end_date']; ?></td>
                <td><?php echo $row['booking_time']; ?></td>
                <td>₹<?php echo $total_amount; ?></td>
                <td><?php echo $row['transaction_id'] ?: '-'; ?></td>
                <td>
                    <span class="badge bg-<?php echo $statusClass; ?> px-3 py-2">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <div class="btn-group btn-group-sm" role="group">
                        <?php if($row['status']=='Awaiting Approval'): ?>
                            <a class="btn btn-success" title="Approve" 
                               href="approve.php?id=<?php echo $row['booking_id']; ?>&action=approve">✔</a>
                            <a class="btn btn-warning" title="Decline" 
                               href="approve.php?id=<?php echo $row['booking_id']; ?>&action=decline">✖</a>
                        <?php endif; ?>

                        <?php if(!in_array($row['status'], ['Cancelled','Expired','Completed'])): ?>
                            <a class="btn btn-danger" title="Cancel" 
                               href="dashboard.php?cancel_id=<?php echo $row['booking_id']; ?>" 
                               onclick="return confirm('Are you sure you want to cancel this booking?');">🗑</a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include('../includes/footer.php'); ?>

<style>
.table th, .table td { color: orange; vertical-align: middle; }
.table-responsive { background-color: rgba(0,0,0,0.85); padding: 20px; border-radius: 10px; }
.styled-text { color: orange; text-shadow:1px 1px 2px black; }
.badge { font-size:0.9rem; }
.btn-group .btn { margin: 0 2px; }
</style>
