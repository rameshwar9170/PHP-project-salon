<?php
include("../db/db.php");
include("header.php");

if (isset($_POST['submit'])) {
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

  

  $add=date("Y-m-d");

  $sqlSave = "INSERT INTO employee_master (employee_name, salary_days, salary, comission_per,comission_product, email_id, contact, address, date_of_birth, pancard_no, username, password, designation, add_date) VALUES ('$employee_name', '$salary_days', '$salary', '$comission_per','$comission_product', '$email_id', '$contact', '$address', '$date_of_birth', '$pancard_no', '$username', '$password', '$designation', '$add')";
  $STH = $conn->query($sqlSave);

  if ($STH) {
    echo '<script type="text/javascript">alert("Employee added successfully.");</script>';
  } else {
    echo '<script type="text/javascript">alert("Error: Could not add employee.");</script>';
  }
}
?>

<!-- Font Awesome -->
<link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
<!-- Ionicons -->
<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css"> 

<!-- AdminLTE styled form -->
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Employee Register Form</h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Fill Complete Form</h3>
        </div>
        <form method="post" action="">
          <div class="card-body">
            <div class="row">
              <!-- First Column -->
              <div class="col-md-6">
                <div class="form-group">
                  <label for="employee_name">Employee Name</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" name="employee_name" id="employee_name" placeholder="John Doe" required>
                  </div>
                </div>

                <div class="form-group">
                  <label for="address">Address</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-building"></i></span>
                    <input type="text" name="address" id="address" class="form-control" placeholder="Kolhapur" required>
                  </div>
                </div>

                <div class="form-group">
                  <label for="email_id">Email Id</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" id="email_id" class="form-control" name="email_id" placeholder="john.doe@example.com" required>
                  </div>
                </div>

                <div class="form-group">
                  <label for="contact">Contact No</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                    <input type="text" id="contact" class="form-control" name="contact" placeholder="9878654536" required>
                  </div>
                </div>

                <div class="form-group">
                  <label for="designation">Designation</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                    <select id="designation" class="form-control" name="designation" required>
                      <option value="">Select Designation</option>
                      <option value="worker">Worker</option>
                      <option value="accountant">Accountant</option>
                    </select>
                  </div>
                </div>

              </div>

              <!-- Second Column -->
              <div class="col-md-6">
                <div class="form-group">
                  <label for="date_of_birth">Date Of Birth</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" required>
                  </div>
                </div>

                <div class="form-group">
                  <label for="pancard_no">Pancard No</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                    <input type="text" id="pancard_no" name="pancard_no" class="form-control" placeholder="ABCDEF1234" >
                  </div>
                </div>

                <div class="form-group" hidden>
                  <label for="username">Username</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                    <input type="text" id="username" class="form-control" name="username" placeholder="Username" >
                  </div>
                </div>

                <div class="form-group" hidden>
                  <label for="password">Password</label>
                  <div class="input-group">
                    <span class="input-group-text" onclick="togglePasswordVisibility()">
                      <i class="fas fa-eye-slash" id="password-icon"></i>
                    </span>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" >
                  </div>
                </div>
              </div>
            </div>


            <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="time_slot">Salary Days</label>
                                <div class="input-group">
                                   <input type="number" id="salary_days" name="salary_days" class="form-control" placeholder="" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="note">Salary</label>
                                <div class="input-group">
                                    <input type="number" id="salary" name="salary" class="form-control" placeholder="" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="note">Comission % on Work amount</label>
                                <div class="input-group">
                                    <input type="number" id="comission_per" name="comission_per" class="form-control" placeholder="%" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="note">Comission % on product Amount</label>
                                <div class="input-group">
                                    <input type="number" id="comission_product" name="comission_product" class="form-control" placeholder="%" required>
                                </div>
                            </div>
                        </div>
                         
                    </div>
          </div>

          <div class="card-footer">
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>

<script>
function togglePasswordVisibility() {
  const passwordField = document.getElementById("password");
  const passwordIcon = document.getElementById("password-icon");

  if (passwordField.type === "password") {
    passwordField.type = "text";
    passwordIcon.classList.remove("fa-eye-slash");
    passwordIcon.classList.add("fa-eye");
  } else {
    passwordField.type = "password";
    passwordIcon.classList.remove("fa-eye");
    passwordIcon.classList.add("fa-eye-slash");
  }
}
</script>

<?php include("footer.php"); ?>
