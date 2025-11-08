<?php
include("../db/db.php");
include("header.php");

$sql = "SELECT * FROM attendance_master";
$result = $conn->query($sql);

// Handle deletion of records
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_delete'])) {
    $attendanceID = $_POST['attendanceID'];
    $sqlDelete = "DELETE FROM attendance_master WHERE attendanceID = :attendanceID";
    $stmt = $conn->prepare($sqlDelete);
    $stmt->execute([':attendanceID' => $attendanceID]);
    echo '<script type="text/javascript">alert("Record deleted successfully."); window.location.href="attendance_master_table.php";</script>';
}
?>

<body>
<div class="wrapper">
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
  

    <!-- Main content -->
    <section class="content" style="margin-top:2%">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <!-- /.card -->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Employee Attendance Status</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Employee Name</th>
                      <th>Date</th>
                      <th>Attendance</th>
                      <th>Check In</th>
                      <th>Check Out</th>
                      <th>Leave Type</th>
                      <th>Notes</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    while ($row = $result->fetch()) {
                      echo "<tr>";
                    
                      echo "<td>" . getemployee_name($conn, $row["employee_id"]) . "</td>";
                      echo "<td>{$row['date']}</td>";
                      echo "<td>{$row['attend']}</td>"; 
                      echo "<td>{$row['checkin']}</td>";
                      echo "<td>{$row['checkout']}</td>";
                      echo "<td>{$row['leavetype']}</td>";
                      echo "<td>{$row['notes']}</td>";
                      echo "<td align='center'>
                            <a href='edit_attendance.php?attendanceID={$row['attendanceID']}' class='btn btn-primary'><i class='fas fa-edit'></i> Edit</a>
                            <form action='' method='POST' style='display:inline;'>
                               <input type='hidden' name='attendanceID' value='{$row['attendanceID']}'>
                               <button type='submit' name='submit_delete' onclick='return confirm(\"Are you sure you want to delete this record?\");' class='btn btn-danger'><i class='fas fa-trash'></i> Delete</button>
                            </form>
                            </td>";
                      echo "</tr>";
                    }
                    ?>
                  </tbody>
                  <tfoot>
                    <tr>
                      <th>Employee Name</th>
                      <th>Date</th>
                      <th>Attendance</th>
                      <th>Check In</th>
                      <th>Check Out</th>
                      <th>Leave Type</th>
                      <th>Notes</th>
                      <th>Actions</th>
                    </tr>
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

</div>
<!-- /.wrapper -->

<?php include ("footer.php"); ?>
