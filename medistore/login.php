<?php
session_start();
$errors = array();

// Connect to main database for login
$connect = new mysqli("localhost", "root", "", "umarpharma");
if ($connect->connect_error) {
    die("Connection Failed : " . $connect->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        if ($email == "") {
            $errors[] = "Email is required";
        }
        if ($password == "") {
            $errors[] = "Password is required";
        }
    } else {
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = $connect->query($sql);

        if ($result && $result->num_rows == 1) {
            $password_md5 = md5($password);
            $mainSql = "SELECT * FROM users WHERE email = '$email' AND password = '$password_md5'";
            $mainResult = $connect->query($mainSql);

            if ($mainResult && $mainResult->num_rows == 1) {
                $value = $mainResult->fetch_assoc();
                $user_id = $value['user_id'];

                // Set session for user and user-specific database
                $_SESSION['userId'] = $user_id;
                if ($user_id == 1) {
                    unset($_SESSION['userDb']); // admin uses main DB
                } else {
                    $_SESSION['userDb'] = "pharmacy_user" . $user_id;
                }

                echo '<div class="popup popup--icon -success js_success-popup popup--visible">
                        <div class="popup__background"></div>
                        <div class="popup__content">
                            <h3 class="popup__content__title">Success</h3>
                            <p>Login Successfully</p>
                            <p>' . "<script>setTimeout(\"location.href = 'dashboard.php';\",1500);</script>" . '</p>
                        </div>
                    </div>';
                exit;
            } else {
                echo '<div class="popup popup--icon -error js_error-popup popup--visible">
                        <div class="popup__background"></div>
                        <div class="popup__content">
                            <h3 class="popup__content__title">Error</h3>
                            <p>Incorrect email/password combination</p>
                            <p><a href="login.php"><button class="button button--error" data-for="js_error-popup">Close</button></a></p>
                        </div>
                    </div>';
            }
        } else {
            echo '<div class="popup popup--icon -error js_error-popup popup--visible">
                    <div class="popup__background"></div>
                    <div class="popup__content">
                        <h3 class="popup__content__title">Error</h3>
                        <p>Email does not exist</p>
                        <p><a href="login.php"><button class="button button--error" data-for="js_error-popup">Close</button></a></p>
                    </div>
                </div>';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Umar Pharmacy Management System</title>
    <link rel="stylesheet" href="assets/css/popup_style.css">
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
            position: relative; /* Added for the footer positioning */
        }
        .login-card {
            background: rgba(255, 255, 255, 0.9); /* Semi-transparent background */
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .login-logo {
            display: block;
            margin: 0 auto 20px;
            width: 250px;
        }
        .login-form label {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        .login-form .form-control {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid #ccc;
        }
        .login-form .btn {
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
        .signup-btn {
            background-color: #4CAF50; /* Green color for the Sign Up button */
            margin-top: 15px; /* Add space between the buttons */
        }

    </style>
</head>
<body>
<div class="login-card">
    <center><img src="./assets/uploadImage/Logo/logo2.png" class="login-logo" alt="Umar Pharma Logo"></center>
    <?php
    if ($errors) {
        foreach ($errors as $e) {
            echo "<div class='alert alert-danger'>$e</div>";
        }
    }
    ?>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" id="loginForm" class="login-form">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="text" name="email" id="email" class="form-control" placeholder="Email" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" title="Invalid email address" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Remember me</label>
        </div>
        <div class="forgot-phone">
            <a href="#">Forgot Password?</a>
        </div>

        <div>
            <button type="submit" name="login" class="btn btn-flat m-b-30 m-t-30">Sign in</button>
        </div>
        <div>
            <a href="register.php">
                <button type="button" class="btn signup-btn m-t-30">Register</button>
            </a>
        </div>
    </form>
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
