<?php
include("../db/db.php");
include("header.php");

$employee_id = $_GET['employee_id'];

// Check if the form is submitted for updating
if (isset($_POST["submit"])) {
    // Get form data
    $employee_name = $_POST['employee_name'];
    $email_id = $_POST['email_id'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $date_of_birth = $_POST['date_of_birth'];
    $pancard_no = $_POST['pancard_no'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $designation = $_POST['designation'];
    $salary_days= $_POST['salary_days']; 
      $salary= $_POST['salary'];
      $comission_per= $_POST['comission_per'];
      $comission_product= $_POST['comission_product'];

    // Update query
    $sql_save = "UPDATE employee_master SET 
                    employee_name = '$employee_name',
                    salary_days = '$salary_days', 
                    salary = '$salary', 
                    comission_per = '$comission_per', 
                    comission_product = '$comission_product',  
                    email_id = '$email_id', 
                    contact = '$contact', 
                    address = '$address', 
                    date_of_birth = '$date_of_birth', 
                    pancard_no = '$pancard_no', 
                    username = '$username', 
                    password = '$password',
                    designation = '$designation'
                  WHERE employee_id = '$employee_id'";

    // Execute query
    $save = $conn->query($sql_save);

    if ($save) {
        echo '<script type="text/javascript">
                alert("Employee details updated successfully.");
                window.location.href = "employee_master_table.php";  // Redirect after success
              </script>';
    } else {
        echo '<script type="text/javascript">
                alert("Error updating details. Please try again.");
              </script>';
    }
}

$sqlEditProduct = "SELECT * FROM employee_master WHERE employee_id = " . $employee_id;
$STHEditProduct = $conn->query($sqlEditProduct);
$STHEditProduct->setFetchMode(PDO::FETCH_ASSOC);
$rowEditProduct = $STHEditProduct->fetch();
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Card for editing employee details -->
        <div class="card mb-6">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0">Edit Employee Details</h5>
                
            </div>
            <div class="card-body">
                <!-- Form to update employee details -->
                <form method="post" action="">
                    <!-- Hidden field for employee_id (this is passed in the URL) -->
                    <input type="hidden" name="employee_id" value="<?php echo $rowEditProduct['employee_id']; ?>" />

                    <!-- Two-column layout for form fields -->
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <label class="col-form-label" for="employee_name">Employee Name</label>
                            <input type="text" class="form-control" name="employee_name" id="employee_name" value="<?php echo $rowEditProduct['employee_name']; ?>" required />
                        </div>
                        <div class="col-sm-6">
                            <label class="col-form-label" for="email_id">Email Id</label>
                            <input type="email" id="email_id" class="form-control" name="email_id" value="<?php echo $rowEditProduct['email_id']; ?>" required />
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <label class="col-form-label" for="contact">Contact No</label>
                            <input type="text" id="contact" class="form-control" name="contact" value="<?php echo $rowEditProduct['contact']; ?>" required />
                        </div>
                        <div class="col-sm-6">
                            <label class="col-form-label" for="address">Address</label>
                            <input type="text" name="address" id="address" class="form-control" value="<?php echo $rowEditProduct['address']; ?>" required />
                        </div>

                       
                    </div>

                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <label class="col-form-label" for="date_of_birth">Date Of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" value="<?php echo $rowEditProduct['date_of_birth']; ?>" required />
                        </div>
                        <div class="col-sm-6">
                            <label class="col-form-label" for="pancard_no">Pancard No</label>
                            <input type="text" id="pancard_no" name="pancard_no" class="form-control" value="<?php echo $rowEditProduct['pancard_no']; ?>" required />
                        </div>
                    </div>

                    <div class="row mb-4" hidden>
                        <div class="col-sm-6">
                            <label class="col-form-label" for="username">Username</label>
                            <input type="text" id="username" class="form-control" name="username" value="<?php echo $rowEditProduct['username']; ?>" />
                        </div>
                        <div class="col-sm-6">
                            <label class="col-form-label" for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control" value="<?php echo $rowEditProduct['password']; ?>" />
                        </div>
                    </div>
                     <div class="row mb-4">
                      <div class="col-sm-6">
                          <label for="designation">Designation</label>
                          
                            <select id="designation" class="form-control" name="designation" required>
                              <option value="<?php echo $rowEditProduct['designation']; ?>"><?php echo $rowEditProduct['designation']; ?></option>
                              <option value="worker">Worker</option>
                              <option value="accountant">Accountant</option>
                            </select>
                          
                        </div>
                        </div>

                        <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="time_slot">Salary Days</label>
                                <div class="input-group">
                                   <input type="number" id="salary_days" name="salary_days" class="form-control" value="<?php echo $rowEditProduct['salary_days']; ?>" required >
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="note">Salary</label>
                                <div class="input-group">
                                    <input type="number" id="salary" name="salary" class="form-control" value="<?php echo $rowEditProduct['salary']; ?>" required >
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="note">Comission % on Work amount</label>
                                <div class="input-group">
                                    <input type="number" id="comission_per" name="comission_per" class="form-control" value="<?php echo $rowEditProduct['comission_per']; ?>" required >
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="note">Comission % on product Amount</label>
                                <div class="input-group">
                                    <input type="number" id="comission_product" name="comission_product" class="form-control" value="<?php echo $rowEditProduct['comission_product']; ?>" required >
                                </div>
                            </div>
                        </div>
                         
                    </div>
                    <!-- Submit button -->
                    <div class="row justify-content-end">
                        <div class="col-sm-9">
                            <button type="submit" name="submit" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
