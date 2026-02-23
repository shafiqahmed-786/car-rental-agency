<?php
require_once '../../controllers/BookingController.php';

$controller = new BookingController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($controller->bookCar($_POST)) {
        echo "Car booked successfully.";
        echo "<br><a href='list.php'>Back to Cars</a>";
    } else {
        echo "Booking failed.";
    }
}
?>