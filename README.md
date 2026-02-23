# 🚗 Car Rental Agency System

A role-based web application built using Core PHP, MySQL, HTML, CSS, and Bootstrap.  
The system allows car rental agencies to manage vehicles and bookings, while customers can browse and rent available cars.

---

## 📌 Project Overview

This application simulates a real-world car rental platform with two user roles:

- **Car Rental Agency**
- **Customer**

The system implements role-based authentication, relational database design, and clean MVC-style architecture.

---

## 🏗️ Features

### 🔐 Authentication
- Separate registration for Customers and Agencies
- Secure login using password hashing (`password_hash`, `password_verify`)
- Role-based session management
- Logout functionality

---

### 🏢 Agency Features
- Add new cars
- Edit existing car details
- View all bookings for their cars
- Dashboard statistics:
  - Total Cars
  - Total Bookings

---

### 👤 Customer Features
- View all available cars
- Select rental duration
- Choose start date
- Book cars
- View "My Bookings" page

---

### 📊 Dashboard
- Role-based dashboard interface
- Action cards for navigation
- Booking and car statistics (Agency)

---

## 🗄️ Database Design

The database is normalized and includes foreign key relationships.

### Tables:

- `users`
- `cars`
- `bookings`

Foreign key relationships:
- `cars.agency_id → users.id`
- `bookings.car_id → cars.id`
- `bookings.customer_id → users.id`

The SQL file (`car_rental.sql`) is included for easy setup.

---

## 🧱 Project Structure


car-rental-agency/
│
├── config/ # Database configuration
├── controllers/ # Application controllers
├── models/ # Database models
├── views/ # UI pages (auth, cars, agency, customer)
├── assets/ # CSS styling
├── car_rental.sql # Database export file
├── index.php # Entry point
└── logout.php


The project follows a simplified MVC structure:
- Models → Database logic
- Controllers → Business logic
- Views → Presentation layer

---

## ⚙️ Installation & Setup

### 1️⃣ Requirements
- XAMPP (Apache + MySQL)
- PHP 8+
- MySQL

---

### 2️⃣ Setup Steps

1. Move the project folder to:


C:\xampp\htdocs\


2. Start Apache and MySQL from XAMPP.

3. Open phpMyAdmin:


http://localhost/phpmyadmin


4. Create a new database named:


car_rental


5. Import the provided file:


car_rental.sql


6. Open the application in browser:


http://localhost/car-rental-agency/


---

## 🔒 Security Practices Implemented

- Password hashing
- Prepared statements (PDO)
- Session-based authentication
- Role-based authorization
- Foreign key constraints

---

## 🎨 UI

- Built using Bootstrap 5
- Responsive layout
- Clean dashboard interface
- Professional card & table design

---

## 🛠️ Technologies Used

- Core PHP (MVC-style architecture)
- MySQL
- HTML5
- CSS3
- Bootstrap 5

---

## 📌 Assignment Notes

- SQL file included for database replication
- Clean and modular code structure
- Proper folder organization
- Role-based access implemented
- Responsive and simple UI

---

## 👨‍💻 Author

Shafiq Ahmed

Developed as part of a Software Development Engineering (Web) internship assignment.

---