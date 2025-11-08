<?php 
session_start();
include('db/db.php');

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if the user is admin
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['username'] = 'admin';
        echo '<script>alert("Admin Login successful!"); window.location.href = "admin/dashboard.php";</script>';
        exit();
    } else {
        $sql = "SELECT * FROM employee_master WHERE username = :username AND password = :password";
        $STH = $conn->prepare($sql);
        $STH->bindParam(':username', $username);
        $STH->bindParam(':password', $password);
        $STH->execute();

        $data = $STH->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            $_SESSION['username'] = $data['username'];
            echo '<script>alert("Login successful!"); window.location.href = "dashboard.php";</script>';
            exit();
        } else {
            echo '<script>alert("Incorrect username or password.");</script>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>C3 Unisex Saloon Dashboard</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo" align="center">
    <img src="c3salon_logo.png" width="200px" height="150px"><br>
    <a href="#"><b>C3 Unisex Salon System</b></a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Sign in to start your session</p>

      <form action="" method="POST">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          
          <div class="col-4">
            <button type="submit" name="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
        </div>
      </form>

     
      
    </div>
  </div>
</div>

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
