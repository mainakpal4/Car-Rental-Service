<?php 
include('includes/db.php'); 
include('includes/header.php'); 
// session_start(); <-- remove if already started in header

if(!isset($_GET['id'])) { 
    echo '<div class="alert alert-danger">Car not found</div>'; 
    include('includes/footer.php'); 
    exit; 
}

$car_id = intval($_GET['id']);
$carQ = mysqli_query($conn, "SELECT * FROM cars WHERE car_id=$car_id");
if(mysqli_num_rows($carQ)==0){ 
    echo '<div class="alert alert-danger">Car not found</div>'; 
    include('includes/footer.php'); 
    exit; 
}
$car = mysqli_fetch_assoc($carQ);

$booking_error = '';
$per_day = $car['price_per_day'];
$total_quantity = $car['quantity']; // total stock

$available_cars = $total_quantity;

if($_SERVER['REQUEST_METHOD']=='POST') {
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    if (strtotime($end) < strtotime($start)) {
        $booking_error = 'End date cannot be before start date.';
    } else {
        // 1. Count already booked cars (only overlapping ones)
        $check = mysqli_query($conn, "
            SELECT COUNT(*) as booked_count 
            FROM bookings 
            WHERE car_id=$car_id 
              AND status IN ('Pending Payment','Awaiting Approval','Approved')
              AND start_date <= '$end' 
              AND end_date >= '$start'
        ");
        $booked = mysqli_fetch_assoc($check);
        $available_cars = $total_quantity - $booked['booked_count'];
        if ($available_cars < 0) $available_cars = 0;

        if($available_cars <= 0) {
            $booking_error = 'Car is not available for selected dates.';
        } else {
            if(!isset($_SESSION['customer'])) {
                $_SESSION['after_login'] = ['car_id'=>$car_id,'start'=>$start,'end'=>$end];
                header('Location: login.php');
                exit;
            }

            // 2. Pick ONE car from inventory that is not booked in the date range
            $invQ = mysqli_query($conn, "
                SELECT inv.inventory_id, inv.registration_number
                FROM car_inventory inv
                WHERE inv.car_id=$car_id
                AND inv.inventory_id NOT IN (
                    SELECT b.inventory_id 
                    FROM bookings b
                    WHERE b.car_id=$car_id
                      AND b.status IN ('Pending Payment','Awaiting Approval','Approved')
                      AND b.start_date <= '$end' 
                      AND b.end_date >= '$start'
                )
                LIMIT 1
            ");

            if(mysqli_num_rows($invQ) > 0){
                $carInventory = mysqli_fetch_assoc($invQ);
                $inventory_id = $carInventory['inventory_id'];
                $registration_number = $carInventory['registration_number'];

                $uid = $_SESSION['customer']['customer_id'];
                $time = date('Y-m-d H:i:s');
                mysqli_query($conn, "
                    INSERT INTO bookings 
                    (customer_id, car_id, start_date, end_date, status, booking_time, inventory_id) 
                    VALUES ($uid, $car_id, '$start', '$end', 'Pending Payment', '$time', $inventory_id)
                ");

                $booking_id = mysqli_insert_id($conn);

                $_SESSION['message'] = "Booking created. Assigned Car Registration: $registration_number. Please pay within 6 hours.";
                header("Location: payment.php?id=$booking_id");
                exit;

            } else {
                $booking_error = 'No available car to assign for selected dates.';
            }
        }
    }
}
?>

<video autoplay muted loop id="bgVideo">
    <source src="assets/videos/background.mp4" type="video/mp4">
</video>

<div class="container mt-4 content">
    <h3 class="styled-text mb-4"><?php echo htmlspecialchars($car['car_name']); ?> Details</h3>
    <?php if($booking_error) echo '<div class="alert alert-danger">'.$booking_error.'</div>'; ?>
    <div class="row">
        <div class="col-md-6">
            <img src="assets/images/<?php echo $car['image_url']; ?>" class="img-fluid">
        </div>
        <div class="col-md-6">
            <p>Model: <?php echo htmlspecialchars($car['car_model']); ?></p>
            <p>Price per day: ₹<span id="per_day" class="highlight"><?php echo $per_day; ?></span></p>
            <p>Available Cars: <span id="available_cars" class="highlight"><?php echo $available_cars; ?></span></p>
            <form method="post" id="bookingForm">
                <input type="hidden" name="car_id" value="<?php echo $car['car_id']; ?>">
                <div class="mb-3">
                    <label>Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>End Date</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" required>
                </div>
                <p>Total Amount: ₹<span id="total_amount" class="highlight"><?php echo $per_day; ?></span></p>
                <button id="bookBtn" class="btn btn-success">Book</button>
            </form>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<style>
#bgVideo {position: fixed; top:0; left:0; min-width:100%; min-height:100%; width:auto; height:auto; z-index:-1; object-fit:cover;}
.content {position: relative; z-index: 1; color: orange; font-weight: 600; text-shadow: 1px 1px 3px black;}
.styled-text {color: orange; font-size:2rem; font-weight: 700; text-shadow: 2px 2px 5px black;}
p, label, span {color: orange;}
.highlight {font-size: 1.3rem; font-weight: 700; text-shadow: 1px 1px 2px black;}
</style>

<script>
const startInput = document.getElementById('start_date');
const endInput = document.getElementById('end_date');
const totalAmountSpan = document.getElementById('total_amount');
const perDay = parseInt(document.getElementById('per_day').innerText);
const availableSpan = document.getElementById('available_cars');
const bookBtn = document.getElementById('bookBtn');

// Set min date to today
const today = new Date().toISOString().split('T')[0];
startInput.setAttribute('min', today);
endInput.setAttribute('min', today);

function calculateTotal() {
    const startDate = new Date(startInput.value);
    const endDate = new Date(endInput.value);
    if(startDate && endDate && endDate >= startDate) {
        const diffTime = endDate - startDate;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        totalAmountSpan.innerText = diffDays * perDay;
    } else {
        totalAmountSpan.innerText = perDay;
    }
}

function validateDates(e) {
    const startDate = new Date(startInput.value);
    const endDate = new Date(endInput.value);
    const todayDate = new Date();
    todayDate.setHours(0,0,0,0);

    if (startDate < todayDate) {
        alert("Start date cannot be in the past.");
        e.preventDefault();
        return false;
    }
    if (endDate < startDate) {
        alert("End date cannot be before start date.");
        e.preventDefault();
        return false;
    }
    if (parseInt(availableSpan.innerText) <= 0) {
        alert("No cars available for selected dates.");
        e.preventDefault();
        return false;
    }
    return true;
}

startInput.addEventListener('change', () => {
    endInput.min = startInput.value;
    calculateTotal();
    updateAvailability();
});
endInput.addEventListener('change', () => {
    calculateTotal();
    updateAvailability();
});

document.getElementById('bookingForm').addEventListener('submit', validateDates);

function updateAvailability() {
    const startDate = startInput.value;
    const endDate = endInput.value;
    if (!startDate || !endDate) return;

    fetch(`check_availability.php?car_id=<?php echo $car_id; ?>&start=${startDate}&end=${endDate}`)
        .then(response => response.json())
        .then(data => {
            availableSpan.innerText = data.available;
            bookBtn.disabled = data.available <= 0;
        });
}
</script>
