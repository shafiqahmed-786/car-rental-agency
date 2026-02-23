<?php
require_once __DIR__ . '/../config/database.php';

class Booking {

    private $conn;
    private $table = "bookings";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function createBooking($car_id, $customer_id, $start_date, $days, $total) {

        $query = "INSERT INTO " . $this->table . "
                  (car_id, customer_id, start_date, number_of_days, total_amount)
                  VALUES (:car_id, :customer_id, :start_date, :days, :total)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':car_id', $car_id);
        $stmt->bindParam(':customer_id', $customer_id);
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':days', $days);
        $stmt->bindParam(':total', $total);

        return $stmt->execute();
    }

    public function getBookingsByAgency($agency_id) {

        $query = "SELECT bookings.*, users.name AS customer_name,
                         cars.vehicle_model
                  FROM bookings
                  JOIN cars ON bookings.car_id = cars.id
                  JOIN users ON bookings.customer_id = users.id
                  WHERE cars.agency_id = :agency_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':agency_id', $agency_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBookingsByCustomer($customer_id) {

        $query = "SELECT bookings.*, cars.vehicle_model
                  FROM bookings
                  JOIN cars ON bookings.car_id = cars.id
                  WHERE bookings.customer_id = :customer_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ ADD THIS METHOD
    public function countBookingsByAgency($agency_id) {

        $query = "SELECT COUNT(*) as total
                  FROM bookings
                  JOIN cars ON bookings.car_id = cars.id
                  WHERE cars.agency_id = :agency_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':agency_id', $agency_id);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['total'];
    }
}