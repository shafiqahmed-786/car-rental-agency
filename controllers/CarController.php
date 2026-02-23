<?php

require_once __DIR__ . '/../models/Car.php';

class CarController {

    private $carModel;

    public function __construct() {

        // ✅ Start session safely (only if not already started)
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->carModel = new Car();
    }

    private function checkAgency() {

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'agency') {
            header("Location: /car-rental-agency/views/auth/login.php");
            exit;
        }
    }

    public function addCar($data) {
        $this->checkAgency();

        return $this->carModel->addCar(
            $_SESSION['user_id'],
            $data['vehicle_model'],
            $data['vehicle_number'],
            $data['seating_capacity'],
            $data['rent_per_day']
        );
    }

    public function updateCar($data) {
        $this->checkAgency();

        return $this->carModel->updateCar(
            $data['id'],
            $data['vehicle_model'],
            $data['vehicle_number'],
            $data['seating_capacity'],
            $data['rent_per_day']
        );
    }

    public function getCar($id) {
        return $this->carModel->getCarById($id);
    }
}