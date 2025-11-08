<?php
include("../db/db.php");
include("header.php");

$role = isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'User'; 
if (isset($_POST['submit'])) {
    
    $id = $_POST['id'];
    $appointment_date = $_POST['appointment_date'];
    $service_id = implode(", ", $_POST['service_id']); 
    $time_slot = $_POST['time_slot'];
    $note = $_POST['note'];

    $sqlSave = "INSERT INTO appointment_master (id, appointment_date, service_id, time_slot, note) 
                VALUES ('$id', '$appointment_date', '$service_id', '$time_slot', '$note')";
    $STH = $conn->query($sqlSave);

    if ($STH) {
        echo '<script type="text/javascript">alert("Appointment added successfully.");</script>';
    } else {
        echo '<script type="text/javascript">alert("Could not add Appointment.");</script>';
    }
}
?>

<!-- Appointment Form -->
<div class="content-wrapper">
    <section class="content" style="padding-top:30px;">
        <div class="card">
            <div class="card-header">
                <h5>Appointment Register Form</h5>
            </div>
            <form method="post" action="">
                <div class="card-body">
                    <div class="row">
                        <!-- Appointment ID and Appointment Date -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="appointment_id">Appointment ID</label>
                                <div class="input-group">
                                    <input type="text" readonly class="form-control" id="appointment_id" name="appointment_id" 
                                           value="<?php
                                               $sql_Qry = "SELECT MAX(appointment_id) AS max_id FROM appointment_master";
                                               $result = $conn->query($sql_Qry)->fetch(PDO::FETCH_ASSOC);
                                               echo isset($result['max_id']) ? $result['max_id'] + 1 : 1;
                                           ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="appointment_date">Date</label>
                                <div class="input-group">
                                    <input type="date" class="form-control" id="appointment_date" name="appointment_date" required>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Name and Services -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id">Customer Name</label>
                                <div class="input-group">
                                     <?php
                $id = isset($_POST['id']) ? $_POST['id'] : null;
                $full_name = $id ? getcustomer_name($conn, $id) : '';
            ?>
            <input type="text" class="form-control" id="full_name" name="full_name" 
                   value="<?= htmlspecialchars($full_name); ?>" readonly required>
            <input type="hidden" id="id" name="id" value="<?= htmlspecialchars($id); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="services">Services</label>
                                <div class="input-group">
                                    <select name="service_id[]" multiple required class="form-control select2" id="service_id" data-placeholder="Select services...">
                                        <?php
                                        $sql = "SELECT * FROM service_master";
                                        $result = $conn->query($sql);
                                        while ($row = $result->fetch()) {
                                            echo "<option value='" . $row['service_id'] . "'>" . $row['service_name'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Time Slot and Notes -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="time_slot">Select Slot</label>
                                <div class="input-group">
                                    <select id="time_slot" name="time_slot" class="form-control" required>
                                        <option value="">Select Time Slot</option>
                                        <?php
                                        $start_time = 10; // Start at 10:00 AM
                                        $end_time = 21;   // End at 9:00 PM
                                        $time_format = 'h:i A'; // 12-hour format with AM/PM

                                        for ($hour = $start_time; $hour <= $end_time; $hour++) {
                                            $slot_time = date($time_format, strtotime("$hour:00"));
                                            echo "<option value='$slot_time'>$slot_time</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="note">Notes</label>
                                <div class="input-group">
                                    <textarea id="note" name="note" class="form-control" rows="2" 
                                              placeholder="Enter notes here..."></textarea>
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
    </section>
</div>

<?php include("footer.php"); ?>

<script>
    $(document).ready(function() {
      
        $('#service_id').select2({
            placeholder: "Select services...",
            width: '100%' 
        });
    });
</script>
