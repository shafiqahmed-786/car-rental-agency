<?php
session_start();
require_once '../../models/Booking.php';
require_once '../partials/navbar.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'agency') {
    header("Location: ../auth/login.php");
    exit;
}

$bookingModel = new Booking();
$bookings = $bookingModel->getBookingsByAgency($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agency Bookings</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/car-rental-agency/assets/css/style.css">
</head>

<body>

<div class="container page-container">

    <h2 class="mb-4">Booked Cars</h2>

    <?php if (empty($bookings)): ?>
        <div class="alert alert-info">
            No bookings yet for your cars.
        </div>
    <?php else: ?>

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped table-hover">

                        <thead class="table-dark">
                            <tr>
                                <th>Car</th>
                                <th>Customer</th>
                                <th>Start Date</th>
                                <th>Days</th>
                                <th>Total (₹)</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td><?php echo $booking['vehicle_model']; ?></td>
                                    <td><?php echo $booking['customer_name']; ?></td>
                                    <td><?php echo $booking['start_date']; ?></td>
                                    <td><?php echo $booking['number_of_days']; ?></td>
                                    <td><?php echo $booking['total_amount']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    <?php endif; ?>

</div>

</body>
</html>