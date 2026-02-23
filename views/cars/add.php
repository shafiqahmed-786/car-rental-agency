<?php
session_start();
require_once '../../controllers/CarController.php';
require_once '../partials/navbar.php';

$controller = new CarController();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($controller->addCar($_POST)) {
        $message = "Car added successfully.";
    } else {
        $message = "Failed to add car.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Car</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/car-rental-agency/assets/css/style.css">
</head>
<body>

<div class="container page-container">

    <h2 class="mb-4">Add New Car</h2>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="card p-4 shadow-sm" style="max-width: 600px;">
        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Vehicle Model</label>
                <input type="text" name="vehicle_model" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Vehicle Number</label>
                <input type="text" name="vehicle_number" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Seating Capacity</label>
                <input type="number" name="seating_capacity" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Rent per Day (₹)</label>
                <input type="number" step="0.01" name="rent_per_day" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success w-100">
                Add Car
            </button>

        </form>
    </div>

</div>

</body>
</html>