<?php
require_once '../../controllers/AuthController.php';

$auth = new AuthController();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = $auth->register($_POST);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Car Rental</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/car-rental-agency/assets/css/style.css">
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card p-4 shadow" style="width: 420px;">

        <h3 class="text-center mb-4">Create Account</h3>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" 
                       name="name" 
                       class="form-control" 
                       placeholder="Enter your full name" 
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" 
                       name="email" 
                       class="form-control" 
                       placeholder="Enter your email" 
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" 
                       name="password" 
                       class="form-control" 
                       placeholder="Create a password" 
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Register As</label>
                <select name="role" class="form-select" required>
                    <option value="">Select Role</option>
                    <option value="customer">Customer</option>
                    <option value="agency">Car Rental Agency</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success w-100">
                Register
            </button>

        </form>

        <div class="text-center mt-3">
            <small>
                Already have an account?
                <a href="login.php">Login here</a>
            </small>
        </div>

    </div>

</div>

</body>
</html>