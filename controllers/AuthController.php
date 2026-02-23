<?php

require_once __DIR__ . '/../models/User.php';

class AuthController {

    private $userModel;

    public function __construct() {
        $this->userModel = new User();
        session_start();
    }

    public function register($data) {

        if (
            empty($data['name']) ||
            empty($data['email']) ||
            empty($data['password']) ||
            empty($data['role'])
        ) {
            return "All fields are required.";
        }

        return $this->userModel->register(
            $data['name'],
            $data['email'],
            $data['password'],
            $data['role']
        ) ? "Registration successful." : "Registration failed.";
    }

    public function login($data) {

        if (empty($data['email']) || empty($data['password'])) {
            return "Email and password are required.";
        }

        $user = $this->userModel->login(
            $data['email'],
            $data['password']
        );

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: /car-rental-agency/views/dashboard.php");
            exit;
        }

        return "Invalid credentials.";
    }
}