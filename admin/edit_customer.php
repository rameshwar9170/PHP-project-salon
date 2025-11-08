<?php
include("../db/db.php");
include("header.php");

$cust_id = $_GET['cust_id'];

if (isset($_POST['submit'])) 
{
    $full_name = $_POST['full_name'];
    $mobile_number = $_POST['mobile_number'];
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $password = $_POST['password'];
     $anniversary_date = $_POST['anniversary_date'];
     $address = $_POST['address'];
     $city = $_POST['city'];
     
        $sqlSave = "UPDATE `customer_master` SET `full_name`='$full_name',`mobile_number`='$mobile_number',`date_of_birth`='$date_of_birth',`gender`='$gender',`password`='$password',`anniversary_date`='$anniversary_date',`address`='$address',`city`='$city' WHERE `id`='$cust_id'";
        $STH = $conn->query($sqlSave);

        if ($STH) {
            echo '<script type="text/javascript">alert("Details updated successfully.");</script>';
           
        } else {
            echo '<script type="text/javascript">alert("failed. Please try again.");</script>';
        }
   
}


$sqlEditCust = "SELECT * FROM customer_master WHERE id = '$cust_id'";
$STHEditCust = $conn->query($sqlEditCust);
$rowEditCust = $STHEditCust->fetch(PDO::FETCH_ASSOC);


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
                                        <input type="text" class="form-control" name="full_name" id="full_name" placeholder="Enter full name" required value="<?php echo ($rowEditCust['full_name']); ?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="mobile_number">Mobile Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="text" class="form-control" name="mobile_number" id="mobile_number" placeholder="Enter mobile number" required value="<?php echo ($rowEditCust['mobile_number']); ?>">
                                    </div>
                                </div>

                                                               
                                <div class="form-group">
                                    <label for="anniversary_date">Anniversary Day</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        <input type="date" class="form-control" name="anniversary_date" id="anniversary_date" value="<?php echo ($rowEditCust['anniversary_date']); ?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" name="password" id="password" placeholder="Enter password" value="<?php echo ($rowEditCust['password']); ?>">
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
                                            <option value="<?php echo ($rowEditCust['gender']); ?>" selected><?php echo ($rowEditCust['gender']); ?></option>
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
                                        <input type="date" class="form-control" name="date_of_birth" id="date_of_birth" value="<?php echo ($rowEditCust['date_of_birth']); ?>">
                                    </div>
                                </div>
 
                                <div class="form-group">
                                        <label for="address">Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                            <textarea class="form-control" name="address" id="address" placeholder="Enter address" ><?php echo ($rowEditCust['address']); ?></textarea>
                                        </div>
                                    </div>
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <div class="input-group">
                                        
                                        <input type="text" class="form-control" name="city" id="city" placeholder="city" value="<?php echo ($rowEditCust['city']); ?>" required>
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