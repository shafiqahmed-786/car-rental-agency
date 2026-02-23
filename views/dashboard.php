<?php
session_start();

require_once '../models/Car.php';
require_once '../models/Booking.php';

$carModel = new Car();
$bookingModel = new Booking();

$totalCars = 0;
$totalBookings = 0;

if ($_SESSION['role'] === 'agency') {
    $totalCars = $carModel->countCarsByAgency($_SESSION['user_id']);
    $totalBookings = $bookingModel->countBookingsByAgency($_SESSION['user_id']);
}

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

require_once 'partials/navbar.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Car Rental</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/car-rental-agency/assets/css/style.css">
</head>

<body>

<div class="container page-container">

    <div class="card mb-4">
        <div class="card-body">
            <h3 class="mb-2">
                Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>
            </h3>
            <p class="text-muted">
                Role: <strong><?php echo ucfirst($_SESSION['role']); ?></strong>
            </p>
        </div>
    </div>

    <div class="row">

        <!-- Available Cars -->
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Browse Cars</h5>
                    <p class="card-text">
                        View all available cars for rent.
                    </p>
                    <a href="/car-rental-agency/views/cars/list.php" 
                       class="btn btn-primary w-100">
                        View Cars
                    </a>
                </div>
            </div>
        </div>

        <!-- Agency Actions -->
        <?php if ($_SESSION['role'] === 'agency'): ?>

            <div class="col-md-4 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Add New Car</h5>
                        <p class="card-text">
                            Add a new vehicle to your fleet.
                        </p>
                        <a href="/car-rental-agency/views/cars/add.php" 
                           class="btn btn-success w-100">
                            Add Car
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">View Bookings</h5>
                        <p class="card-text">
                            See all customer bookings for your cars.
                        </p>
                        <a href="/car-rental-agency/views/agency/bookings.php" 
                           class="btn btn-warning w-100">
                            View Bookings
                        </a>
                    </div>
                </div>
            </div>

        <?php endif; ?>
        <?php if ($_SESSION['role'] === 'agency'): ?>

        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total Cars</h5>
                    <h3><?php echo $totalCars; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total Bookings</h5>
                    <h3><?php echo $totalBookings; ?></h3>
                </div>
            </div>
        </div>

        <?php endif; ?>

        </div>

</div>

</body>
</html>