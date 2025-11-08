<?php
include("../db/db.php");
include("header.php");

if (isset($_POST['submit'])) {
    $full_name = $_POST['full_name'];
    $mobile_number = $_POST['mobile_number'];
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $password = $_POST['password'];
     $anniversary_date = $_POST['anniversary_date'];
     $address = $_POST['address'];
     $city = $_POST['city'];
     $add=date("Y-m-d");
   
    $checkQuery = "SELECT * FROM customer_master WHERE mobile_number = '$mobile_number'";
    $result = $conn->query($checkQuery);

    if ($result->rowCount() > 0) {
        echo '<script type="text/javascript">alert("This mobile number is already registered.");</script>';
    } else {
     
        $sqlSave = "INSERT INTO customer_master (full_name, mobile_number, date_of_birth, gender, password, anniversary_date, address, city, add_date) VALUES ('$full_name', '$mobile_number', '$date_of_birth', '$gender', '$password','$anniversary_date', '$address', '$city', '$add')";
        $STH = $conn->query($sqlSave);

        if ($STH) {
            echo '<script type="text/javascript">alert("Congratulations! You have successfully registered.");</script>';
            echo '<script type="text/javascript">window.location.href="customer_master.php";</script>';
        } else {
            echo '<script type="text/javascript">alert("Registration failed. Please try again.");</script>';
        }
    }
}
?>


<link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Customer Register Form</h1>
                </div>
                <div class="col-sm-6" align="right">
                    <a href="upload_csv.php" class="btn btn-success">Upload CSV of Customer</a> 
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Register a New Customer</h3>
                </div>
                <form method="post" action="">
                    <div class="card-body">
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="full_name">Full Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" name="full_name" id="full_name" placeholder="Enter full name" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="mobile_number">Mobile Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="text" class="form-control" name="mobile_number" id="mobile_number" placeholder="Enter mobile number" required>
                                    </div>
                                </div>

                                                               
                                <div class="form-group">
                                    <label for="anniversary_date">Anniversary Day</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        <input type="date" class="form-control" name="anniversary_date" id="anniversary_date" >
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" name="password" id="password" placeholder="Enter password" >
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="gender">Gender</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                        <select class="form-control" name="gender" id="gender" required>
                                            <option value="" disabled selected>Select gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="date_of_birth">Date of Birth</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        <input type="date" class="form-control" name="date_of_birth" id="date_of_birth" >
                                    </div>
                                </div>
 
                                <div class="form-group">
                                        <label for="address">Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                            <textarea class="form-control" name="address" id="address" placeholder="Enter address" ></textarea>
                                        </div>
                                    </div>
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <div class="input-group">
                                        
                                        <input type="text" class="form-control" name="city" id="city" placeholder="city" required>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
<?php
include("footer.php");
?>