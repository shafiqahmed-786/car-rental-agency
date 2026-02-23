<?php
require_once '../../controllers/CarController.php';
require_once '../partials/navbar.php';

$controller = new CarController();

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$car = $controller->getCar($_GET['id']);

if (!$car) {
    echo "Car not found.";
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_POST['id'] = $_GET['id'];

    if ($controller->updateCar($_POST)) {
        $message = "Car updated successfully.";
        $car = $controller->getCar($_GET['id']); // Refresh data
    } else {
        $message = "Failed to update car.";
    }
}
?>

<h2>Edit Car</h2>

<p><?php echo $message; ?></p>

<form method="POST">
    <input type="text" name="vehicle_model" 
           value="<?php echo $car['vehicle_model']; ?>" required><br><br>

    <input type="text" name="vehicle_number" 
           value="<?php echo $car['vehicle_number']; ?>" required><br><br>

    <input type="number" name="seating_capacity" 
           value="<?php echo $car['seating_capacity']; ?>" required><br><br>

    <input type="number" step="0.01" name="rent_per_day" 
           value="<?php echo $car['rent_per_day']; ?>" required><br><br>

    <button type="submit">Update Car</button>
</form>