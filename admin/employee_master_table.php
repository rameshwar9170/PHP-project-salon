<?php
include("../db/db.php");
include("header.php");


if (isset($_POST["submit_delete"])) {
    $employee_id = $_POST['employee_id'];
    $sql = "DELETE FROM employee_master WHERE employee_id='$employee_id'";
    if ($conn->query($sql) === TRUE) {
        echo '<script>alert("Employee deleted successfully.");</script>';
    } else {
        echo '<script>alert("Error deleting employee.");</script>';
    }
}


if (isset($_POST["submit_edit"])) {
    $employee_id = $_POST['employee_id'];
    echo '<script type="text/javascript">alert("now you can edit.");</script>';
}

?>
<div class="content-wrapper">
  <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            
 <div class="card">
              <div class="card-header">
                <h3 class="card-title">Employee Master Table</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
              <th>Employee ID</th>
              <th>Employee Name</th>
              <th>Salary Days</th>
              <th>salary</th>
              <th>Comission % Service</th>
              <th>Comission % Product</th>
              <th>Email</th>
              <th>Contact</th>
              <th>Address</th>
              <th>Date of Birth</th>
              
              <th>Designation</th>
              <th>Actions</th>
            </tr>
                  </thead>
         <tbody>
            <?php
            if ($conn) {
                $query = "SELECT * FROM employee_master";
                $result = $conn->query($query);

            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>{$row['employee_id']}</td>
                        <td>{$row['employee_name']}</td>
                        <td>{$row['salary_days']}</td>
                        <td>{$row['salary']}</td>
                        <td>{$row['comission_per']}</td>
                        <td>{$row['comission_product']}</td>
                        <td>{$row['email_id']}</td>
                        <td>{$row['contact']}</td>
                        <td>{$row['address']}</td>
                        <td>".date('d-m-Y', strtotime($row['date_of_birth']))."</td>
                        
                         <td>{$row['designation']}</td>
                        <td>
                            <form method='POST' action=''>
                                <input type='hidden' name='employee_id' value='{$row['employee_id']}'>
                                <!-- Edit button that redirects to edit_employee.php -->
                                <a href='edit_employee.php?employee_id={$row['employee_id']}' class='btn btn-sm btn-primary'>Edit</a>
                                <button type='submit' name='submit_delete' class='btn btn-sm btn-danger'>Delete</button>
                            </form>
                        </td>
                    </tr>";
            }
            } else {
                echo "<tr><td colspan='12' class='text-center text-danger'>Database connection failed. Please check your database settings.</td></tr>";
            }
            ?>
          </tbody>
                 
                </table>
              </div>
              <!-- /.card-body -->
            </div>
          </div>
        </div>
      </div>
    </section>
</div>
<?php include("footer.php"); ?>
