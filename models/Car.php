<?php

require_once __DIR__ . '/../config/database.php';

class Car {

    private $conn;
    private $table = "cars";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function addCar($agency_id, $model, $number, $capacity, $rent) {

        $query = "INSERT INTO " . $this->table . "
                  (agency_id, vehicle_model, vehicle_number, seating_capacity, rent_per_day)
                  VALUES (:agency_id, :model, :number, :capacity, :rent)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':agency_id', $agency_id);
        $stmt->bindParam(':model', $model);
        $stmt->bindParam(':number', $number);
        $stmt->bindParam(':capacity', $capacity);
        $stmt->bindParam(':rent', $rent);

        return $stmt->execute();
    }

    public function getCarsByAgency($agency_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE agency_id = :agency_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':agency_id', $agency_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllCars() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCarById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateCar($id, $model, $number, $capacity, $rent) {

        $query = "UPDATE " . $this->table . "
                  SET vehicle_model = :model,
                      vehicle_number = :number,
                      seating_capacity = :capacity,
                      rent_per_day = :rent
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':model', $model);
        $stmt->bindParam(':number', $number);
        $stmt->bindParam(':capacity', $capacity);
        $stmt->bindParam(':rent', $rent);

        return $stmt->execute();
    }

    public function countCarsByAgency($agency_id) {

    $query = "SELECT COUNT(*) as total FROM cars WHERE agency_id = :agency_id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':agency_id', $agency_id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function countBookingsByAgency($agency_id) {

    $query = "SELECT COUNT(*) as total
              FROM bookings
              JOIN cars ON bookings.car_id = cars.id
              WHERE cars.agency_id = :agency_id";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':agency_id', $agency_id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}