<?php
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Car.php';

class BookingController {

    private $bookingModel;
    private $carModel;

    public function __construct() {
        session_start();
        $this->bookingModel = new Booking();
        $this->carModel = new Car();
    }

    public function bookCar($data) {

        if (!isset($_SESSION['user_id'])) {
            header("Location: ../views/auth/login.php");
            exit;
        }

        if ($_SESSION['role'] !== 'customer') {
            die("Only customers can book cars.");
        }

        $car = $this->carModel->getCarById($data['car_id']);

        $total = $car['rent_per_day'] * $data['number_of_days'];

        return $this->bookingModel->createBooking(
            $data['car_id'],
            $_SESSION['user_id'],
            $data['start_date'],
            $data['number_of_days'],
            $total
        );
    }
}