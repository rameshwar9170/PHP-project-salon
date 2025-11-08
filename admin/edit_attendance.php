<?php
include ("../db/db.php");
include ("header.php");

$attendanceID = $_GET['attendanceID'];

if(isset($_POST["submit_edit"])) {
    $attendanceID = $_POST['attendanceID'];
    echo '<script type="text/javascript">alert("edited successfully.");</script>';
}

// Handling form submission
if (isset($_POST["update"])) {
    $employee_id = $_POST['employee_id'];
    $date = $_POST['date'];
    $attend = $_POST['attend'];
    $leavetype = $_POST['leavetype'];
    $notes = $_POST['notes'];

    // Set checkin and checkout to NULL if the attendance is Absent, otherwise use the provided values
    if ($attend == 'Absent') {
        $checkin = null;
        $checkout = null;
    } else {
        $checkin = !empty($_POST['checkin']) ? date("H:i", strtotime($_POST['checkin'])) : null;
        $checkout = !empty($_POST['checkout']) ? date("H:i", strtotime($_POST['checkout'])) : null;
    }

    // Construct the UPDATE query
    $sql_save = "UPDATE attendance_master SET 
        employee_id='$employee_id', date='$date', checkin='$checkin', checkout='$checkout', attend='$attend', leavetype='$leavetype', notes='$notes'
        WHERE attendanceID = '$attendanceID'";

    $save = $conn->query($sql_save);

    if ($save) {
        echo '<script>alert(" updated successfully.");</script>';
    } else {
        echo '<script>alert("Error updating  employee_master.");</script>';
    }
}


$sqlEditProduct = "SELECT * FROM attendance_master WHERE attendanceID = '$attendanceID'";
$STHEditProduct = $conn->query($sqlEditProduct);
$rowEditProduct = $STHEditProduct->fetch(PDO::FETCH_ASSOC);

if ($rowEditProduct) {
    // Data retrieved successfully
} else {
    echo "Error retrieving data.";
}
?>

<!-- Rest of your code... -->
<div class="content-wrapper" style="padding-top: 30px;">
<section class="content">
  <div class="container-fluid">
    <div class="card card-default">
      <div class="card-header">
        <h3 class="card-title">Update Attendance Record</h3>
      </div> 
      <div class="card-body">
        <form class="form-horizontal" action="" method="POST" enctype="multipart/form-data" id="myForm">
         
          <div class="form-group">
              <div class="row">
                <label for="attendanceID" class="col-md-2">Attendance ID :</label>
                <div class="col-md-4">
                  <input type="text" readonly class="form-control" id="attendanceID" name="attendanceID" value="<?php echo ($rowEditProduct['attendanceID']); ?>">
                </div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <div class="form-group">
                   <label for="employee_id">Employee Name:</label>
                    <select id="employee_id" name="employee_id" class="form-control" required>

                      <?php
                      // Retrieve employee names from database table
                      $sql = "SELECT * FROM employee_master";
                      $result = $conn->query($sql);
                      while ($row = $result->fetch()) {
                          $selected = ($row['employee_id'] == $rowEditProduct['employee_id']) ? 'selected' : '';
                          
                          echo "<option value='" . $row['employee_id'] . "' $selected>" . $row['employee_name'] . "</option>";
                      }
                      ?>
                    </select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                   <label for="date">Date:</label>
                  <input type="date" id="date" name="date" value="<?php echo ($rowEditProduct['date']); ?>" class="form-control" required>
                </div>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <div class="form-group">
                   <label for="attend">Attendance:</label>
                  <select id="attend" name="attend" class="form-control" required>
                      <option value=""><?php echo ($rowEditProduct['attend']); ?></option>
                      <option value="Present">Present</option>
                      <option value="Absent">Absent</option>
                      <option value="Half-Day">Half-Day</option>
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                 <label for="notes">Notes:</label>
                <textarea id="notes" name="notes" class="form-control" rows="1" required><?php echo ($rowEditProduct['notes']); ?></textarea>
                </div>
              </div>
            </div>

            <div class="row mb-3">
               <div class="col-md-6">
               <div class="form-group" id="checkInContainer">
                  <label for="checkin">Check In:</label>
                <select id="checkin" name="checkin" class="form-control">
                  <option value=""><?php echo ($rowEditProduct['checkin']); ?></option>
                    <?php
                    for ($hour = 9; $hour <= 12; $hour++) {
                        $time = sprintf("%02d:00", $hour);
                        echo "<option value='$time'>$time AM</option>";
                        if ($hour < 12) {
                            $time = sprintf("%02d:30", $hour);
                            echo "<option value='$time'>$time AM</option>";
                        }
                    }
                    ?>
                </select>
                </div>
              </div>
              <div class="col-md-6">
               <div class="form-group" id="checkOutContainer">
                  <label for="checkout">Check Out:</label>
                <select id="checkout" name="checkout" class="form-control">
                   <option value=""><?php echo ($rowEditProduct['checkout']); ?></option>
                    <?php
                    for ($hour = 10; $hour <= 17; $hour++) {
                        $time = sprintf("%02d:00", $hour);
                        echo "<option value='$time'>$time AM</option>";
                        if ($hour < 12) {
                            $time = sprintf("%02d:30", $hour);
                            echo "<option value='$time'>$time AM</option>";
                        }
                    }
                    for ($hour = 1; $hour <= 6; $hour++) {
                        $time = sprintf("%02d:00", $hour);
                        echo "<option value='$time'>$time PM</option>";
                        $time = sprintf("%02d:30", $hour);
                        echo "<option value='$time'>$time PM</option>";
                    }
                    ?>
                </select>
                </div>
              </div>
              <div class="col-md-6">
               <div class="form-group" id="leaveTypeContainer">
                  <label for="leavetype">Leave Type:</label>
                <select id="leavetype" name="leavetype" class="form-control">
                   <option value=""><?php echo ($rowEditProduct['leavetype']); ?></option>
                    <option value="">Select Leave Type</option>
                    <option value="Sick Leave">Sick Leave</option>
                    <option value="Family Event">Family Event</option>
                    <option value="Doctor's appointment">Doctor's appointment</option>
                    <option value="Some Other Reason">Some Other Reason</option>
                </select>
                </div>
              </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary" id="update" name="update">Update</button>            
        </form>
      </div>
    </div>
  </div>
</section>
</div>

<script>
    // Show/hide checkInContainer and checkOutContainer based on attendance selection
    document.getElementById('attend').addEventListener('change', function() {
        if (this.value === 'Present' || this.value === 'Half-Day') {
            document.getElementById('checkInContainer').style.display = 'block';
            document.getElementById('checkOutContainer').style.display = 'block';
        } else {
            document.getElementById('checkInContainer').style.display = 'none';
            document.getElementById('checkOutContainer').style.display = 'none';
        }
    });

    // Show/hide leaveTypeContainer based on attendance selection
    document.getElementById('attend').addEventListener('change', function() {
        if (this.value === 'Absent') {
            document.getElementById('leaveTypeContainer').style.display = 'block';
        } else {
            document.getElementById('leaveTypeContainer').style.display = 'none';
        }
    });
</script>

<?php
include("footer.php");
?>
