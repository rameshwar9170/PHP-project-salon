<?php
session_start();
include('db/db.php'); // Include database connection

if (isset($_POST['submit'])) {
    $mobile_number = $_POST['mobile_number'];
    $password = $_POST['password'];

    // Check if the mobile number exists in the database
    $sql = "SELECT * FROM customer_master WHERE mobile_number = :mobile_number";
    $STH = $conn->prepare($sql);
    $STH->bindParam(':mobile_number', $mobile_number);
    $STH->execute();

    $data = $STH->fetch(PDO::FETCH_ASSOC);

    if ($data) {
        // If mobile number exists, verify the password
        if ($data['password'] === $password) { // Direct comparison; consider hashing passwords for security
            $_SESSION['mobile_number'] = $data['mobile_number'];
            $_SESSION['full_name'] = $data['full_name'];
            echo '<script>alert("Login successful!"); window.location.href = "customer_dashboard.php";</script>';
            exit();
        } else {
            echo '<script>alert("Incorrect password.");</script>';
        }
    } else {
        // If mobile number does not exist, redirect to customer_register form
        echo '<script>alert("Mobile number not registered. Redirecting to registration form."); window.location.href = "customer_register.php";</script>';
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Customer Login</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <b>Customer Login</b> 
  </div>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Sign in to start your session</p>
      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="text" name="mobile_number" class="form-control" placeholder="Mobile Number" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-phone"></span></div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        <button type="submit" name="submit" class="btn btn-primary btn-block">Login</button>
      </form>
      <a href="customer_register.php" class="text-center">Register a new account</a>
    </div>
  </div>
</div>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
