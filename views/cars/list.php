<?php
session_start();
require_once '../../models/Car.php';
require_once '../partials/navbar.php';

$carModel = new Car();
$cars = $carModel->getAllCars();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Cars</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/car-rental-agency/assets/css/style.css">
</head>

<body>

<div class="container page-container">

    <h2 class="mb-4">Available Cars</h2>

    <?php if (empty($cars)): ?>
        <div class="alert alert-info">
            No cars available at the moment.
        </div>
    <?php endif; ?>

    <div class="row">
        <?php foreach ($cars as $car): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card mb-4">
                    <div class="card-body">

                        <h5 class="card-title">
                            <?php echo $car['vehicle_model']; ?>
                        </h5>

                        <p class="card-text">
                            <strong>Vehicle Number:</strong> <?php echo $car['vehicle_number']; ?><br>
                            <strong>Seating Capacity:</strong> <?php echo $car['seating_capacity']; ?><br>
                            <strong>Rent per Day:</strong> ₹<?php echo $car['rent_per_day']; ?>
                        </p>

                        <!-- Customer Booking Section -->
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer'): ?>
                            <form method="POST" action="book.php">

                                <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">

                                <div class="mb-2">
                                    <select name="number_of_days" class="form-select" required>
                                        <option value="">Select Days</option>
                                        <option value="1">1 Day</option>
                                        <option value="2">2 Days</option>
                                        <option value="3">3 Days</option>
                                    </select>
                                </div>

                                <div class="mb-2">
                                    <input type="date" name="start_date" class="form-control" required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    Rent Car
                                </button>

                            </form>
                        <?php endif; ?>

                        <!-- Agency Edit Section -->
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'agency'): ?>
                            <a href="edit.php?id=<?php echo $car['id']; ?>" 
                               class="btn btn-warning w-100">
                                Edit Car
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>