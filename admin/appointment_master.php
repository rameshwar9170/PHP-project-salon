<?php 
include("../db/db.php");
include("whatsapp_functions.php");
include("header.php");


if(isset($_GET["appointment_id"]))
{
    $appointment_id = $_GET['appointment_id'];
    //echo '<script type="text/javascript"> alert("Update Data Now '.$cataid.'"); </script>';
    $sql_gel_all="SELECT * FROM `appointment_master` WHERE `appointment_id`=$appointment_id";
    //echo $sql_Qry;
    $STHedit = $conn->query($sql_gel_all);
    # setting the fetch mode
    $STHedit->setFetchMode(PDO::FETCH_ASSOC);
    $rowedit = $STHedit->fetch();
} 

if (isset($_POST["submit_delete"])) {
    $appointment_id = $_POST['appointment_id'];
    $sql = "DELETE FROM appointment_master WHERE appointment_id = :appointment_id"; // Use Prepared Statement
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':appointment_id', $appointment_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo '<script>alert(" deleted successfully."); window.location.href = "appointment_master.php";</script>';
    } else {
        echo '<script>alert("Error deleting ");</script>';
    }
}

// Handle send reminder
if (isset($_POST["send_reminder"])) {
    $appointment_id = $_POST['appointment_id'];
    
    // Get appointment details
    $query = "SELECT am.*, cm.full_name, cm.mobile_number 
              FROM appointment_master am 
              JOIN customer_master cm ON am.id = cm.id 
              WHERE am.appointment_id = :appointment_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':appointment_id', $appointment_id, PDO::PARAM_INT);
    $stmt->execute();
    $appointment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($appointment) {
        $customerName = $appointment['full_name'];
        $customerMobile = $appointment['mobile_number'];
        $formattedDate = date('d-m-Y', strtotime($appointment['appointment_date']));
        $formattedTime = $appointment['time_slot'];
        
        // Send WhatsApp reminder
        $result = sendAppointmentReminder($customerMobile, $customerName, $formattedDate, $formattedTime);
        
        if($result['success']) {
            echo '<script>alert("Appointment reminder sent successfully to ' . $customerName . '!"); window.location.href = "appointment_master.php";</script>';
            exit;
        } else {
            echo '<script>alert("Failed to send appointment reminder."); window.location.href = "appointment_master.php";</script>';
            exit;
        }
    }
}

if (isset($_POST['submit'])) 
{
    $id = $_POST['custid'];
    $full_name = $_POST['full_name'];
    $mobile_number = $_POST['mobile_number'];
    $appointment_date = $_POST['appointment_date'];
    $service_id = implode(", ", $_POST['service_id']);
    $employee_id = implode(", ", $_POST['employee_id']); 
    $time_slot = $_POST['time_slot'];
    $note = $_POST['note'];
    $add_date=date("Y-m-d");


    if($id=="")
    {
        $sqlSave = "INSERT INTO customer_master (id, full_name, mobile_number, add_date) VALUES ('$id', '$full_name', '$mobile_number', '$add_date')";
        $STH = $conn->query($sqlSave);
        $id =$conn->lastInsertId();
    }

    $sqlSave = "INSERT INTO appointment_master (id, appointment_date, service_id, employee_id, time_slot, note, add_date, enquiry_by) VALUES ('$id', '$appointment_date', '$service_id','$employee_id', '$time_slot', '$note','$add_date', 'Admin')";
    //echo $sqlSave;
    $STH = $conn->query($sqlSave);
 
    if ($STH) {
        // Send appointment reminder via WhatsApp API
        $customerName = getcustomer_name($conn, $id);
        $customerMobile = getcustomer_number($conn, $id);
        
        // Format date and time for WhatsApp message
        $formattedDate = date('d-m-Y', strtotime($appointment_date));
        $formattedTime = $time_slot;
        
        // Send WhatsApp message using API
        $result = sendAppointmentReminder($customerMobile, $customerName, $formattedDate, $formattedTime);
        
        if($result['success']) {
            echo '<script type="text/javascript">alert("Appointment created and reminder sent successfully!"); window.location.href = "appointment_master.php";</script>';
            exit;
        } else {
            echo '<script type="text/javascript">alert("Appointment created but failed to send WhatsApp reminder."); window.location.href = "appointment_master.php";</script>';
            exit;
        }
    } else {
        echo '<script type="text/javascript">alert("Could not add Appointment."); window.location.href = "appointment_master.php";</script>';
        exit;
    }
}

?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="content-wrapper">
    <!-- Appointment Form -->
    <section class="content" style="padding-top:30px;">
        <div class="card">
            <div class="card-header" hidden>
                <h5>Appointment Register Form
                <a href="invoice.php" class="btn btn-success">Add new Invoice</a> </h5>
            </div>
            <form method="post" action="">
                <div class="card-body">
                    
                    <!-- Time Slot and Notes -->
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="appointment_id">Appointment ID</label>
                                <div class="input-group">
                                    <input type="text" readonly class="form-control" id="appointment_id" name="appointment_id" 
                                           value="<?php if(isset($_GET["appointment_id"])){ echo $rowedit['appointment_id']; } else { $sql_Qry = "SELECT MAX(appointment_id) AS max_id FROM appointment_master";
                                               $result = $conn->query($sql_Qry)->fetch(PDO::FETCH_ASSOC);
                                               echo isset($result['max_id']) ? $result['max_id'] + 1 : 1;
                                           } ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="appointment_date">Date</label>
                                <div class="input-group">
                                    <input type="date" class="form-control" value='<?php if(isset($_GET["appointment_id"])){ echo $rowedit['appointment_date']; } else { echo date("Y-m-d"); }?>' id="appointment_date" name="appointment_date" required>
                                </div>
                            </div>
                        </div>
                         <div class="col-md-3">
                            <div class="form-group">
                                 <label class="control-label">Mobile</label>
                                    <div class="input-group">
                                        <input type="number" onblur="checkmobile()" class="form-control" required id="mobile_number" name="mobile_number" list="customermobileList" value="<?php 
                                        if(isset($_GET["appointment_id"])) { echo getcustomer_number($conn, $rowedit['id']); }?>">
                                        <datalist id="customermobileList">
                                        <?php 
                                        $sql_gel_all="SELECT * FROM `customer_master`";
                                       // echo $sql_gel_all;
                                        $STHAlls = $conn->query($sql_gel_all);
                                        $STHAlls->setFetchMode(PDO::FETCH_ASSOC);

                                        while($rowCustNames = $STHAlls->fetch())
                                        {
                                            echo "<option>".$rowCustNames['mobile_number']."</option>";
                                        }
                                        ?>
                                    </datalist>
                                    </div>
                                
                            </div>
                        </div>

                        <script type="text/javascript">
                            
                            function checkmobile()
                                {
                                    var mobile_number=document.getElementById("mobile_number").value;
                                    //var custid=document.getElementById("custid").value;
                                   // alert(mobile_number);
                                    if (mobile_number!='0' || mobile_number!='') 
                                    {
                                        //alert("hi");
                                        var xhttp = new XMLHttpRequest();
                                        xhttp.onreadystatechange = function() {
                                        if (this.readyState == 4 && this.status == 200) {
                                          // alert(this.responseText);
                                            const obj = JSON.parse(this.responseText);
                                           if (obj.custid=='0') 
                                           {
                                                alert("New Customer");
                                                //document.getElementById("mobile_number").value = ''; 
                                           }
                                           else
                                           {

                                            document.getElementById("custid").value = obj.custid;  
                                            document.getElementById("full_name").value = obj.full_name;  
                                            //document.getElementById("mobile_number").value = obj.mobile_number;  
                                            //document.getElementById("date_of_birth").value = obj.date_of_birth;  
                                            //document.getElementById("gender").value = obj.gender;  
                                            //document.getElementById("address").value = obj.address;  
                                            //document.getElementById("city").value = obj.city;
                                            //document.getElementById("walletamount").value = obj.walletamount;    
                                            //updateTotal();
                                           }
                                           
                                        }
                                        };
                                        var plinks="getInvoiceDetails.php?checkmobile=1&mobile_number="+mobile_number;
                                        //alert(plinks);
                                          xhttp.open("GET",plinks , true);
                                          xhttp.send();
                                    }

                                    
                                }

                        </script>

                        <div class="col-md-5">
                            <div class="form-group">
                               <label for="id">Customer Name</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" required name="full_name" id="full_name" value="<?php 
                                        if(isset($_GET["appointment_id"])) { echo getcustomer_name($conn, $rowedit['id']);}?>">
                                    <input hidden type="text" class="form-control"  name="custid" id="custid" value="<?php 
                                        if(isset($_GET["appointment_id"])) { echo $rowedit['id'];}?>">
                                   
                                    
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Time Slot and Notes -->
                    <div class="row">
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="services">Services</label>
                                <?php
                                     if (isset($_GET["appointment_id"])) 
                                     {
                                        $emplist  = $rowedit['service_id'];
                                        $allempid = explode(",", $emplist);
                                        
                                        ?>
                                         <input type="text" readonly class="form-control" value='<?php for($i=0;$i<(count($allempid));$i++)
                                          {
                                            echo getservice_name($conn,$allempid[$i]).",";
                                          } ?>' id="appointment_date" name="appointment_date" required>

                                        
                                     <?php  }
                                      else
                                      {
                                        echo '<select name="service_id[]" multiple class="form-control select2" id="service_id" required>';
                                        $sql = "SELECT * FROM service_master";
                                        $result = $conn->query($sql);
                                        while ($row = $result->fetch()) {
                                            echo "<option value='".$row['service_id']."'>".$row['service_name']."</option>";
                                        }
                                        echo '</select>';
                                      }
                                        ?>
                              
                                    
                               
                            </div>
                        </div>
                       
                    </div>


                    <!-- Time Slot and Notes -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="time_slot">Add Time Slot</label>
                                <div class="input-group">
                                    <select id="time_slot" name="time_slot" class="form-control" required>
                                        <option value="">Select Time Slot</option>
                                        <?php
                                        $start_time = 9; // Start at 10:00 AM
                                        $end_time = 23;   // End at 9:00 PM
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
                         <div class="col-md-6">
                           
                            <div class="form-group">
                                <label for="services">Employee</label>
                                    <select name="employee_id[]" multiple required class="form-control select2" id="employee_id" >
                                   <option value="">Select</option>

                                        <?php
                                        $sql = "SELECT * FROM employee_master";
                                        $result = $conn->query($sql);
                                        while ($row = $result->fetch()) {
                                            echo "<option value='".$row['employee_id']."'>".$row['employee_name']."</option>";
                                        }
                                        ?>
                                    </select>
                                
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

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Appointments</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Appointment ID</th>
                                        <th>Customer Name</th>
                                        <th>Appointment Date</th>
                                        <th>Service</th>
                                        <th>Employee</th>
                                        <th>Time Slot</th>
                                        <th>Note</th>
                                        <th>Send Reminder</th>
                                        <th>Delete</th>
                                        <th>Invoice</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM appointment_master where invoiceid='0'";
                                    $result = $conn->query($query);

                                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                        echo "<tr>
                                                <td>{$row['appointment_id']}</td>
                                                <td>" . getcustomer_name($conn, $row['id']) . "</td>
                                                <td>".date('d-m-Y', strtotime($row['appointment_date']))."</td>
                                                <td>" . getservice_name($conn, $row['service_id']) . "</td>
                                                 <td>" . getemployee_ids($conn, $row['employee_id']) . "
                                                </td> 
                                                <td>{$row['time_slot']}</td>
                                                <td>{$row['note']}</td>
                                                <td>
                                                    <form method='POST' action='' style='display:inline;'>
                                                        <input type='hidden' name='appointment_id' value='{$row['appointment_id']}'>
                                                        <button type='submit' name='send_reminder' class='btn btn-success btn-sm'>
                                                            <i class='fab fa-whatsapp'></i> Send
                                                        </button>
                                                    </form>
                                                </td>
                                                <td>
                                                    <form method='POST' action='' style='display:inline;'>
                                                        <input type='hidden' name='appointment_id' value='{$row['appointment_id']}'>
                                                        <button type='submit' name='submit_delete' class='btn btn-danger btn-sm'>Delete</button>
                                                    </form>
                                                </td>
                                                <td>";
                                            if($row['invoiceid']=='0')
                                            {
                                                echo "<a href='invoice.php?appointment_id={$row['appointment_id']}'><button class='btn btn-info' type='button'>Invoice</button></a>";
                                            }
                                            else
                                            {
                                                echo "Invoice Generated";
                                            }
                                            echo "</td>
                                            </tr>";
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
