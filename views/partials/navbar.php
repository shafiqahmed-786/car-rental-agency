<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/car-rental-agency/views/dashboard.php">
            Car Rental System
        </a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/car-rental-agency/views/cars/list.php">
                        Available Cars
                    </a>
                </li>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'agency'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/car-rental-agency/views/cars/add.php">
                            Add Car
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/car-rental-agency/views/agency/bookings.php">
                            View Bookings
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/car-rental-agency/views/customer/bookings.php">
                            My Bookings
                    </a>
                    </li>
                <?php endif; ?>

            </ul>

            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <span class="navbar-text text-white me-3">
                            <?php echo $_SESSION['name']; ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/car-rental-agency/logout.php">
                            Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/car-rental-agency/views/auth/login.php">
                            Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>