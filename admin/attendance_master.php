<?php
include("../db/db.php");
include("header.php");

$todayDate = date('Y-m-d');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employee_id = $_POST['employee_id'];
    $date = $_POST['date'];
    $attend = $_POST['attend'];
    $leavetype = $_POST['leavetype'];
    $notes = $_POST['notes'];

    
    if ($date > $todayDate) {
        $errorMessage = "Future dates cannot be added for attendance.";
    } else {
        if ($attend == 'Absent') {
            $checkin = null;
            $checkout = null;
        } else {
            $checkin = !empty($_POST['checkin']) ? date("H:i", strtotime($_POST['checkin'])) : null;
            $checkout = !empty($_POST['checkout']) ? date("H:i", strtotime($_POST['checkout'])) : null;
        }

        // Insert attendance record into the database
        $sqlSave = "INSERT INTO `attendance_master` SET 
                    employee_id='$employee_id',
                    date='$date',
                    checkin='$checkin',
                    checkout='$checkout',
                    attend='$attend',
                    leavetype='$leavetype',
                    notes='$notes'";
        $STH = $conn->query($sqlSave);

        echo '<script type="text/javascript">alert("Record added successfully."); window.location.href="attendance_master.php";</script>';
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_delete'])) {
    $attendanceID = $_POST['attendanceID'];
    $sqlDelete = "DELETE FROM attendance_master WHERE attendanceID = :attendanceID";
    $stmt = $conn->prepare($sqlDelete);
    $stmt->execute([':attendanceID' => $attendanceID]);
    echo '<script type="text/javascript">alert("Record deleted successfully."); window.location.href="attendance_master.php";</script>';
}

// Fetch today's attendance (do not add tomorrow's attendance)
$sqlToday = "SELECT * FROM attendance_master WHERE date = :todayDate ORDER BY attendanceID DESC";
$stmtToday = $conn->prepare($sqlToday);
$stmtToday->execute([':todayDate' => $todayDate]);

// Fetch all past attendance records
$sqlPast = "SELECT * FROM attendance_master WHERE date < :todayDate ORDER BY date DESC, attendanceID DESC";
$stmtPast = $conn->prepare($sqlPast);
$stmtPast->execute([':todayDate' => $todayDate]);

?><div class="content-wrapper">
  <section class="content" style="padding: 20px;">
    <div class="card">
      <div class="card-header bg-primary text-white">
        <h3 class="card-title">Attendance Master Form</h3>
      </div>
      <div class="card-body">
         <?php if (!empty($errorMessage)) { ?>
                    <div class="alert alert-danger"><?php echo $errorMessage; ?></div>
                <?php } ?>
        <form action="#" method="post" enctype="multipart/form-data">
          <!-- Attendance ID -->
          <div class="form-group row">
            <label for="attendanceID" class="col-md-3 col-form-label">Attendance ID:</label>
            <div class="col-md-9">
              <input type="text" readonly class="form-control" id="attendanceID" name="attendanceID" 
                     value='<?php
                     $sql_Qry = "SELECT MAX(`attendanceID`) FROM `attendance_master`";
                     $STH = $conn->query($sql_Qry);
                     $STH->setFetchMode(PDO::FETCH_ASSOC);
                     $row = $STH->fetch();
                     echo isset($row['MAX(`attendanceID`)']) && $row['MAX(`attendanceID`)'] != "" 
                          ? $row['MAX(`attendanceID`)'] + 1 : 1;
                     ?>'>
            </div>
          </div>

          <!-- Employee Name & Date -->
          

          <div class="form-group row">
           <label for="employee_id" class="col-md-3 col-form-label">Employee Name:</label>
            <div class="col-md-9">
                <select class="form-control" required id="employee_id" name="employee_id">
                <option>Select Employee</option>
                <?php
                $sql = "SELECT * FROM employee_master";
                $result = $conn->query($sql);
                while ($row = $result->fetch()) {

                  echo "<option value='" . $row['employee_id'] . "'>" . $row['employee_name'] . "</option>";
                }
                ?>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label for="date" class="col-md-3 col-form-label">Date:</label>
            <div class="col-md-9">
              <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" class="form-control">
            </div>
          </div>

          <!-- Attendance & Notes -->
          <div class="form-group row">
            <label for="attend" class="col-md-3 col-form-label">Attendance:</label>
            <div class="col-md-9">
              <select id="attend" name="attend" class="form-control">
                <option value="">Select Attendance</option>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Half-Day">Half-Day</option>
              </select>
            </div>
          </div>

          

        <!-- Check-In -->
<div class="form-group row" id="checkInContainer" style="display: none; margin-left: 25%;">
  <label for="checkin" class="col-md-3 col-form-label">Check In:</label>
  <div class="col-md-9">
    <select id="checkin" name="checkin" class="form-control">
      <option value="">Select Check In Time</option>
      <?php
      for ($hour = 9; $hour <= 12; $hour++) {
        echo "<option value='$hour:00'>$hour:00 AM</option>";
        echo "<option value='$hour:30'>$hour:30 AM</option>";
      }
      ?>
    </select>
  </div>
</div>

<!-- Check-Out -->
<div class="form-group row" id="checkOutContainer" style="display: none; margin-left: 25%;">
  <label for="checkout" class="col-md-3 col-form-label">Check Out:</label>
  <div class="col-md-9">
    <select id="checkout" name="checkout" class="form-control">
      <option value="">Select Check Out Time</option>
      <?php
      for ($hour = 10; $hour <= 17; $hour++) {
        echo "<option value='$hour:00'>$hour:00 AM</option>";
        echo "<option value='$hour:30'>$hour:30 AM</option>";
      }
      for ($hour = 1; $hour <= 6; $hour++) {
        echo "<option value='$hour:00'>$hour:00 PM</option>";
        echo "<option value='$hour:30'>$hour:30 PM</option>";
      }
      ?>
    </select>
  </div>
</div>

<!-- Leave Type -->
<div class="form-group row" id="leaveTypeContainer" style="display: none; margin-left: 25%;">
  <label for="leavetype" class="col-md-3 col-form-label">Leave Type:</label>
  <div class="col-md-9">
    <select id="leavetype" name="leavetype" class="form-control">
      <option value="">Select Leave Type</option>
      <option value="Sick Leave">Sick Leave</option>
      <option value="Family Event">Family Event</option>
      <option value="Doctor's appointment">Doctor's Appointment</option>
      <option value="Some Other Reason">Some Other Reason</option>
    </select>
  </div>
</div>


          <div class="form-group row">
            <label for="notes" class="col-md-3 col-form-label">Notes:</label>
            <div class="col-md-9">
              <textarea id="notes" name="notes" class="form-control" placeholder="Enter your note"></textarea>
            </div>
          </div>
          <!-- Submit Button -->
          <div class="form-group">
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </section>


   <!-- Today's Attendance Table -->
    <section class="content" style="margin-top: 2%">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h3 class="card-title">Today's Attendance (Editable)</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Employee Name</th>
                            <th>Date</th>
                            <th>Attendance</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Leave Type</th> <!-- New column for leave type -->
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                       
                          
                             <?php while ($row = $stmtToday->fetch()) { 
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
                </table>
            </div>
        </div>
    </section>

    <!-- Past Attendance Records -->
    <section class="content" style="margin-top: 2%">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="card-title">All Past Attendance Records</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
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
                       
                             <?php while ($row = $stmtPast->fetch()) { 
                      echo "<tr>";
                    
                      echo "<td>" . getemployee_name($conn, $row["employee_id"]) . "</td>";
                      echo "<td>{$row['date']}</td>";
                      echo "<td>{$row['attend']}</td>"; 
                      echo "<td>{$row['checkin']}</td>";
                      echo "<td>{$row['checkout']}</td>";
                      echo "<td>{$row['leavetype']}</td>";
                      echo "<td>{$row['notes']}</td>";
                      echo "<td align='center'>
                           
                            <form action='' method='POST' style='display:inline;'>
                               <input type='hidden' name='attendanceID' value='{$row['attendanceID']}'>
                               <button type='submit' name='submit_delete' onclick='return confirm(\"Are you sure you want to delete this record?\");' class='btn btn-danger'><i class='fas fa-trash'></i> Delete</button>
                            </form>
                            </td>";
                      echo "</tr>";
                    }
                    ?>

                      
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>


<script>
    document.getElementById('attend').addEventListener('change', function() {
        const checkInContainer = document.getElementById('checkInContainer');
        const checkOutContainer = document.getElementById('checkOutContainer');
        const leaveTypeContainer = document.getElementById('leaveTypeContainer');

        if (this.value === 'Present' || this.value === 'Half-Day') {
            checkInContainer.style.display = 'block';
            checkOutContainer.style.display = 'block';
            leaveTypeContainer.style.display = 'none';
        } else if (this.value === 'Absent') {
            checkInContainer.style.display = 'none';
            checkOutContainer.style.display = 'none';
            leaveTypeContainer.style.display = 'block';
        } else {
            checkInContainer.style.display = 'none';
            checkOutContainer.style.display = 'none';
            leaveTypeContainer.style.display = 'none';
        }
    });
</script>

<?php
include("footer.php");
?>
