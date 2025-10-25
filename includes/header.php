<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Car Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Stylish Navbar */
    .navbar-custom {
      background: rgba(0, 0, 0, 0.6); /* semi-transparent dark background */
      backdrop-filter: blur(8px); /* glassy effect */
    }
    .navbar-custom .navbar-brand {
      font-weight: 700;
      font-size: 1.8rem;
      color: #ff7e5f !important;
      background: linear-gradient(90deg, #ec0404ff, #feb47b);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .navbar-custom .nav-link {
      color: white !important;
      font-weight: 500;
      transition: color 0.3s ease, transform 0.3s ease;
    }
    .navbar-custom .nav-link:hover {
      color: #ff7e5f !important;
      transform: scale(1.1);
    }

    /* Optional container styling for content below navbar */
    .container-content {
      margin-top: 20px;
      color: #fff; /* default text color for dark background pages */
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
  <div class="container">
    <a class="navbar-brand" href="/car_rental_project/index.php">AIML Car Rental</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['customer'])): ?>
          <li class="nav-item"><a class="nav-link" href="/car_rental_project/my_bookings.php">My Bookings</a></li>
          <li class="nav-item"><a class="nav-link" href="/car_rental_project/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/car_rental_project/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="/car_rental_project/register.php">Register</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="/car_rental_project/admin/login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container container-content">
