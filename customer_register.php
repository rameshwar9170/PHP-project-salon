<?php
session_start();
include('db/db.php');

// Handle Registration
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $mobile_number = $_POST['mobile_number'];
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $password = $_POST['password'];

    // Check if the mobile number already exists using PDO's rowCount()
    $checkQuery = "SELECT * FROM customer_master WHERE mobile_number = :mobile_number";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bindParam(':mobile_number', $mobile_number, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Mobile number already exists
        echo '<script type="text/javascript">alert("This mobile number is already registered.");</script>';
    } else {
        // Proceed with registration (no password hashing)
        $sqlSave = "INSERT INTO customer_master (full_name, mobile_number, date_of_birth, gender, password) 
                    VALUES (:full_name, :mobile_number, :date_of_birth, :gender, :password)";
        $stmt = $conn->prepare($sqlSave);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':mobile_number', $mobile_number);
        $stmt->bindParam(':date_of_birth', $date_of_birth);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':password', $password);

        try {
            // Execute the query to insert data
            $stmt->execute();

            // If registration is successful, show a success message
            echo '<script type="text/javascript">alert("Congratulations! You have successfully registered.");</script>';
            // Optionally, you can redirect the user to login page or dashboard
            echo '<script type="text/javascript">window.location.href="customer_login.php";</script>';
        } catch (PDOException $e) {
            // Handle the case where duplicate entry occurs (if it still reaches here)
            if ($e->getCode() == 1062) {
                echo '<script type="text/javascript">alert("This mobile number is already registered.");</script>';
            } else {
                echo '<script type="text/javascript">alert("Registration failed. Please check your input.");</script>';
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Customer Register</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="register-logo">
    <b>Customer Register</b>
  </div>
  <div class="card">
    <div class="card-body register-card-body">
      <p class="login-box-msg">Register a new customer</p>
      <form action="" method="post">
        <!-- Full Name -->
        <div class="mb-3">
          <label for="full_name" class="form-label">Full Name</label>
          <div class="input-group">
            <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Enter your full name" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-user"></span></div>
            </div>
          </div>
        </div>

        <!-- Mobile Number -->
        <div class="mb-3">
          <label for="mobile_number" class="form-label">Mobile Number</label>
          <div class="input-group">
            <input type="text" id="mobile_number" name="mobile_number" class="form-control" placeholder="Enter your mobile number" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-phone"></span></div>
            </div>
          </div>
        </div>

        <!-- Date of Birth -->
        <div class="mb-3">
          <label for="date_of_birth" class="form-label">Date of Birth</label>
          <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" required>
        </div>

        <!-- Gender -->
        <div class="mb-3">
          <label for="gender" class="form-label">Gender</label>
          <select id="gender" name="gender" class="form-control" required>
            <option value="" disabled selected>Select your gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>

        <!-- Password -->
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-lock"></span></div>
            </div>
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary btn-block">Register</button>
      </form>

      <!-- Link to Login -->
      <a href="customer_login.php" class="text-center">I already have an account</a>
    </div>
  </div>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
