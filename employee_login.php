<?php
session_start();
include('db/db.php'); // Include database connection

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if the username exists in the database
    $sql = "SELECT * FROM employee_master WHERE username = :username";
    $STH = $conn->prepare($sql);
    $STH->bindParam(':username', $username);
    $STH->execute();

    $data = $STH->fetch(PDO::FETCH_ASSOC);

    if ($data) {
        if ($data['password'] === $password) { // Direct comparison; consider hashing passwords for security
            $_SESSION['username'] = $data['username'];
            $_SESSION['employee_name'] = $data['employee_name'];
            $_SESSION['designation'] = $data['designation'];

            // Redirect based on designation
            if ($data['designation'] === 'worker') {
                echo '<script>alert("Login successful! Redirecting to Employee ( Worker) Dashboard."); window.location.href = "employee/dashboard.php";</script>';
            } elseif ($data['designation'] === 'accountant') {
                echo '<script>alert("Login successful! Redirecting to Accountant Dashboard."); window.location.href = "accountant_dashboard.php";</script>';
            } else {
                echo '<script>alert("Invalid designation. Please contact admin.");</script>';
            }
            exit();
        } else {
            echo '<script>alert("Incorrect password.");</script>';
        }
    } else {
        echo '<script>alert("Username not registered. Redirecting to registration form."); window.location.href = "employee/employee_master.php";</script>';
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Employee Login</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <b>Employee Login</b> 
  </div>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Sign in to start your session</p>
      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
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
    </div>
  </div>
</div>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
