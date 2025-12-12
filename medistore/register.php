<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Connect to main database for registration
$connect = new mysqli("localhost", "root", "", "umarpharma");
if ($connect->connect_error) {
    die("Connection Failed : " . $connect->connect_error);
}

$errors = array();
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password_raw = $_POST['password'];
    $password = md5($password_raw);

    // Check if user exists
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $connect->query($sql);
    if ($result && $result->num_rows > 0) {
        $errors[] = "Email already exists";
    } else {
        // Create user in main users table
        $insert = $connect->query("INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')");
        if ($insert) {
            $user_id = $connect->insert_id;

            // Create new database for user
            $user_db = "pharmacy_user" . $user_id;
            if ($connect->query("CREATE DATABASE `$user_db`")) {

                // Connect to new database and create tables
                $user_connect = new mysqli("localhost", "root", "", $user_db);

                // Load schema.sql (must contain only CREATE TABLE statements, no INSERTs)
                $schema_file = __DIR__ . '/schema.sql';
                if (file_exists($schema_file)) {
                    $schema = file_get_contents($schema_file);
                    if ($user_connect->multi_query($schema)) {
                        // Add default data for new user
                        $user_connect->query("INSERT INTO brands (brand_name, brand_active, brand_status) VALUES ('DefaultBrand', 1, 1)");
                        $user_connect->query("INSERT INTO categories (categories_name, categories_active, categories_status) VALUES ('DefaultCategory', 1, 1)");
                        $user_connect->query("INSERT INTO product (product_name, product_image, brand_id, categories_id, quantity, rate, mrp, bno, expdate, added_date, active, status) VALUES ('Sample Medicine', 'tab.jpg', 1, 1, '100', '10', 15, 'B001', CURDATE(), CURDATE(), 1, 1)");
                        $success = "User registered successfully! You can now login.";
                    } else {
                        $errors[] = "Failed to create tables in user database.";
                    }
                } else {
                    $errors[] = "schema.sql file not found.";
                }
            } else {
                $errors[] = "Failed to create user database.";
            }
        } else {
            $errors[] = "Failed to register user.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Pharmacy Management System</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background: url('assets/uploadImage/Logo/banner4.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Arial', sans-serif;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.9); /* Semi-transparent background */
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .register-logo {
            display: block;
            margin: 0 auto 20px;
            width: 250px;
        }
        .register-form label {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        .register-form .form-control {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid #ccc;
        }
        .register-form .btn {
            border-radius: 50px;
            background-color: #102b49;
            color: white;
            width: 100%;
            padding: 12px;
        }
        .forgot-phone {
            text-align: right;
            margin-top: 10px;
        }
        .forgot-phone a {
            color: #102b49;
            text-decoration: none;
        }
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
            background: rgba(255, 255, 255, 1);
            padding: 10px;
            text-align: center;
        }
        .footer-logo {
            width: 50%;
        }
    </style>
</head>
<body>
<div class="register-card">
    <center><img src="./assets/uploadImage/Logo/logo2.png" class="register-logo" alt="Umar Pharma Logo"></center>
    <?php
    if ($errors) foreach ($errors as $e) echo "<div class='alert alert-danger'>$e</div>";
    if ($success) echo "<div class='alert alert-success'>$success</div>";
    ?>
    <form method="post" action="" class="register-form">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-flat m-b-30 m-t-30">Register</button>
    </form>
    <div class="text-center mt-3">
        <a href="login.php">Already have an account? Login</a>
    </div>
</div>

<footer>
    <div class="container">
        <img src="assets/uploadImage/Logo/footer.jpg" class="footer-logo" alt="Copyright 2025 Developed by Umar">
    </div>
</footer>

<script src="./assets/js/lib/jquery/jquery.min.js"></script>
<script src="./assets/js/lib/bootstrap/js/popper.min.js"></script>
<script src="./assets/js/lib/bootstrap/js/bootstrap.min.js"></script>
<script src="./assets/js/jquery.slimscroll.js"></script>
<script src="./assets/js/sidebarmenu.js"></script>
<script src="./assets/js/lib/sticky-kit-master/dist/sticky-kit.min.js"></script>
<script src="./assets/js/custom.min.js"></script>
</body>
</html>
