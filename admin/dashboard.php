<?php 
include("../db/db.php");
include("header.php");
include("whatsapp_functions.php"); // Include WhatsApp functions

// Handle delete appointment
if (isset($_POST["submit_delete"])) {
    $appointment_id = $_POST['appointment_id'];
    $query = "DELETE FROM appointment_master WHERE appointment_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$appointment_id]);
    echo '<script>alert("Appointment deleted successfully!");</script>';
}

// Handle manual reminder (enhanced with new API)
if (isset($_POST["submit_remind"])) {
    $id = $_POST['id'];
    $mobile = $_POST['mobile'];
    $customerName = $_POST['customer_name'];
    $appointmentDate = isset($_POST['appointment_date']) ? $_POST['appointment_date'] : '';
    $appointmentTime = isset($_POST['appointment_time']) ? $_POST['appointment_time'] : '';
    
    // Check if this is an appointment reminder or loyalty card
    if (!empty($appointmentDate) && !empty($appointmentTime)) {
        // Send appointment reminder with date and time
        $result = sendAppointmentReminder($mobile, $customerName, $appointmentDate, $appointmentTime);
        $messageTypeLog = 'appointment_reminder';
    } else {
        // Send loyalty card promo
        $result = sendWhatsAppMessage($mobile, $customerName, 'loyaltycardpromo');
        $messageTypeLog = 'loyalty_card';
    }
    
    if($result['success']) {
        echo '<script>alert("Reminder sent successfully via WhatsApp API!");</script>';
        
        // Log the message in database (optional - only if table exists)
        try {
            $logStmt = $conn->prepare("INSERT INTO whatsapp_message_log (customer_id, mobile, message_type, status, sent_at) VALUES (?, ?, ?, 'sent', NOW())");
            $logStmt->execute([$id, $mobile, $messageTypeLog]);
        } catch (PDOException $e) {
            // Table doesn't exist - skip logging
        }
    } else {
        echo '<script>alert("Failed to send reminder. Please try again.");</script>';
    }
}

// Handle bulk messaging
if (isset($_POST["send_bulk_messages"])) {
    $messageType = $_POST['message_type'];
    $targetGroup = $_POST['target_group'];
    
    // Get customers based on selection
    if($targetGroup == 'no_visit') {
        $query = "SELECT cm.id, cm.full_name as name, cm.mobile_number as mobile 
                 FROM customer_master cm 
                 WHERE cm.status = '0' 
                 AND cm.id NOT IN (
                     SELECT DISTINCT custid FROM invoice 
                     WHERE MONTH(adddate) = MONTH(CURRENT_DATE - INTERVAL 1 MONTH)
                 )";
    } elseif($targetGroup == 'one_visit') {
        $query = "SELECT cm.id, cm.full_name as name, cm.mobile_number as mobile 
                 FROM customer_master cm 
                 WHERE cm.status = '0' 
                 AND cm.id IN (
                     SELECT custid FROM invoice 
                     WHERE MONTH(adddate) = MONTH(CURRENT_DATE - INTERVAL 1 MONTH)
                     GROUP BY custid HAVING COUNT(*) = 1
                 )";
    } elseif($targetGroup == 'regular_customers') {
        $query = "SELECT cm.id, cm.full_name as name, cm.mobile_number as mobile 
                 FROM customer_master cm 
                 WHERE cm.status = '0' 
                 AND cm.id IN (
                     SELECT custid FROM invoice 
                     WHERE MONTH(adddate) = MONTH(CURRENT_DATE - INTERVAL 1 MONTH)
                     GROUP BY custid HAVING COUNT(*) > 2
                 )";
    } elseif($targetGroup == 'all_active') {
        $query = "SELECT id, full_name as name, mobile_number as mobile 
                 FROM customer_master WHERE status = '0'";
    }
    
    $result = $conn->query($query);
    $customers = $result->fetchAll(PDO::FETCH_ASSOC);
    
    // Send bulk messages
    $bulkResults = sendBulkWhatsAppMessages($customers, $messageType);
    
    $successCount = count(array_filter($bulkResults, function($r) { return $r['success']; }));
    $totalCount = count($bulkResults);
    
    echo '<script>alert("Bulk messages sent! Success: ' . $successCount . ' / ' . $totalCount . '");</script>';
    
    // Log bulk message results
    foreach($bulkResults as $result) {
        $status = $result['success'] ? 'sent' : 'failed';
        $logStmt = $conn->prepare("INSERT INTO whatsapp_message_log (customer_id, mobile, message_type, status, sent_at) VALUES (?, ?, ?, ?, NOW())");
        $logStmt->execute([$result['customer_id'], $result['mobile'], $messageType, $status]);
    }
}

// Handle automated scheduling
if (isset($_POST["schedule_automation"])) {
    $automationType = $_POST['automation_type'];
    $scheduleTime = $_POST['schedule_time'];
    $targetGroup = $_POST['auto_target_group'];
    $messageType = $_POST['auto_message_type'];
    
    // Insert into automation schedule table
    $stmt = $conn->prepare("INSERT INTO whatsapp_automation_schedule (type, schedule_time, target_group, message_type, status, created_at) VALUES (?, ?, ?, ?, 'active', NOW())");
    $stmt->execute([$automationType, $scheduleTime, $targetGroup, $messageType]);
    
    echo '<script>alert("Automation scheduled successfully!");</script>';
}

// Handle quick message templates
if (isset($_POST["send_quick_message"])) {
    $customerId = $_POST['quick_customer_id'];
    $templateType = $_POST['template_type'];
    
    // Get customer details
    $custQuery = "SELECT full_name as name, mobile_number as mobile FROM customer_master WHERE id = ?";
    $custStmt = $conn->prepare($custQuery);
    $custStmt->execute([$customerId]);
    $customer = $custStmt->fetch(PDO::FETCH_ASSOC);
    
    if($customer) {
        // Check if appointment reminder with date/time
        if($templateType == 'appointmentreminder') {
            $appointmentDate = isset($_POST['quick_appointment_date']) ? $_POST['quick_appointment_date'] : '';
            $appointmentTime = isset($_POST['quick_appointment_time']) ? $_POST['quick_appointment_time'] : '';
            
            if(!empty($appointmentDate) && !empty($appointmentTime)) {
                // Format date as dd-mm-yyyy
                $formattedDate = date('d-m-Y', strtotime($appointmentDate));
                $result = sendWhatsAppMessage($customer['mobile'], $customer['name'], $templateType, $formattedDate, $appointmentTime);
            } else {
                echo '<script>alert("Please select appointment date and time!");</script>';
                $result = array('success' => false);
            }
        } else {
            // Other templates (loyalty card, etc.)
            $result = sendWhatsAppMessage($customer['mobile'], $customer['name'], $templateType);
        }
        
        if($result['success']) {
            echo '<script>alert("Quick message sent successfully to ' . $customer['name'] . '!");</script>';
        } else if(isset($result['success'])) {
            echo '<script>alert("Failed to send quick message.");</script>';
        }
    }
}

// Note: getcustomer_name() and getservice_name() are already defined in db/db.php (included at line 2)
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard v1</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- WhatsApp Bulk Messaging Section -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header" style="background-color: #25D366; color: white;">
                            <h3><b><i class="fab fa-whatsapp"></i> WhatsApp Bulk Messaging</b></h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label><strong>Message Type:</strong></label>
                                        <select name="message_type" class="form-control" required>
                                            <option value="loyaltycardpromo">Loyalty Card Promo</option>
                                            <option value="specialoffer">Special Offer</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label><strong>Target Group:</strong></label>
                                        <select name="target_group" class="form-control" required>
                                            <option value="no_visit">No Visit Last Month (RED)</option>
                                            <option value="one_visit">1 Visit Last Month (YELLOW)</option>
                                            <option value="regular_customers">2+ Visits (GREEN)</option>
                                            <option value="all_active">All Active Customers</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label><strong>Preview Count:</strong></label>
                                        <div class="form-control" id="customer-count" style="background-color: #f8f9fa;">
                                            <span class="text-muted">Select target group...</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label>&nbsp;</label><br>
                                        <button type="submit" name="send_bulk_messages" class="btn btn-success btn-block">
                                            <i class="fab fa-whatsapp"></i> Send Bulk Messages
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WhatsApp Automation Scheduling Section -->
    <!-- <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header" style="background-color: #128C7E; color: white;">
                            <h3><b><i class="fas fa-clock"></i> Schedule WhatsApp Automation</b></h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-2">
                                        <label><strong>Automation Type:</strong></label>
                                        <select name="automation_type" class="form-control" required>
                                            <option value="monthly_reminder">Monthly Reminder</option>
                                            <option value="weekly_promo">Weekly Promo</option>
                                            <option value="birthday_wishes">Birthday Wishes</option>
                                            <option value="appointment_followup">Appointment Follow-up</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label><strong>Schedule Time:</strong></label>
                                        <input type="datetime-local" name="schedule_time" class="form-control" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label><strong>Target Group:</strong></label>
                                        <select name="auto_target_group" class="form-control" required>
                                            <option value="no_visit">No Visit Customers</option>
                                            <option value="all_active">All Active</option>
                                            <option value="regular_customers">Regular Customers</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label><strong>Message Type:</strong></label>
                                        <select name="auto_message_type" class="form-control" required>
                                            <option value="loyaltycardpromo">Loyalty Promo</option>
                                            <option value="specialoffer">Special Offer</option>
                                            <option value="appointmentreminder">Appointment Reminder</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label>&nbsp;</label><br>
                                        <button type="submit" name="schedule_automation" class="btn btn-primary btn-block">
                                            <i class="fas fa-calendar-plus"></i> Schedule Automation
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <!-- Quick Message Templates Section -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header" style="background-color: #075E54; color: white;">
                            <h3><b><i class="fas fa-paper-plane"></i> Quick Message Templates</b></h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="" id="quickMessageForm">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label><strong>Customer:</strong></label>
                                        <select name="quick_customer_id" id="quickCustomerSelect" class="form-control select2" required style="width: 100%;">
                                            <option value="">Search by Name or Mobile...</option>
                                            <?php
                                            $quickQuery = "SELECT id, full_name, mobile_number FROM customer_master WHERE status = '0' ORDER BY full_name";
                                            $quickResult = $conn->query($quickQuery);
                                            while($quickCustomer = $quickResult->fetch(PDO::FETCH_ASSOC)) {
                                                echo "<option value='{$quickCustomer['id']}'>{$quickCustomer['full_name']} - {$quickCustomer['mobile_number']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label><strong>Template:</strong></label>
                                        <select name="template_type" id="quickTemplateType" class="form-control" required>
                                            <option value="loyaltycardpromo">Loyalty Card Promo</option>
                                            <option value="appointmentreminder">Appointment Reminder</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2" id="quickDateField" style="display: none;">
                                        <label><strong>Date:</strong></label>
                                        <input type="date" name="quick_appointment_date" class="form-control" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                                    </div>
                                    <div class="col-md-2" id="quickTimeField" style="display: none;">
                                        <label><strong>Time:</strong></label>
                                        <input type="time" name="quick_appointment_time" class="form-control" value="10:00">
                                    </div>
                                    <div class="col-md-2">
                                        <label>&nbsp;</label><br>
                                        <button type="submit" name="send_quick_message" class="btn btn-warning btn-block">
                                            <i class="fas fa-bolt"></i> Send
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <script>
                            // Initialize Select2 for customer search
                            $(document).ready(function() {
                                $('#quickCustomerSelect').select2({
                                    placeholder: 'Type customer name or mobile number...',
                                    allowClear: true,
                                    width: '100%',
                                    minimumInputLength: 0,
                                    matcher: function(params, data) {
                                        // If there are no search terms, return all data
                                        if ($.trim(params.term) === '') {
                                            return data;
                                        }
                                        
                                        // Do not display the item if there is no 'text' property
                                        if (typeof data.text === 'undefined') {
                                            return null;
                                        }
                                        
                                        // Search term
                                        var searchTerm = params.term.toLowerCase();
                                        var text = data.text.toLowerCase();
                                        
                                        // Check if the text contains the search term
                                        if (text.indexOf(searchTerm) > -1) {
                                            return data;
                                        }
                                        
                                        // Return null if the term should not be displayed
                                        return null;
                                    }
                                });
                            });
                            
                            document.getElementById('quickTemplateType').addEventListener('change', function() {
                                var dateField = document.getElementById('quickDateField');
                                var timeField = document.getElementById('quickTimeField');
                                if(this.value === 'appointmentreminder') {
                                    dateField.style.display = 'block';
                                    timeField.style.display = 'block';
                                } else {
                                    dateField.style.display = 'none';
                                    timeField.style.display = 'none';
                                }
                            });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <?php
                            $query = "SELECT COUNT(*) AS total FROM employee_master";
                            $result = $conn->query($query);
                            $data = $result->fetch(PDO::FETCH_ASSOC);
                            $total = $data['total'];
                            ?>
                            <h3><?= $total; ?></h3>
                            <p>Employees</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-bag"></i>
                        </div>
                        <a href="employee_master_table.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-success">
                        <div class="inner">
                            <?php
                            $query = "SELECT COUNT(*) AS total FROM customer_master";
                            $result = $conn->query($query);
                            $data = $result->fetch(PDO::FETCH_ASSOC);
                            $total = $data['total'];
                            ?>
                            <h3><?= $total; ?></h3>
                            <p>Customers</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                        <a href="customer_master_table.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <?php
                            $query = "SELECT COUNT(*) AS total FROM membership_master";
                            $result = $conn->query($query);
                            $data = $result->fetch(PDO::FETCH_ASSOC);
                            $total = $data['total'];
                            ?>
                            <h3><?= $total; ?></h3>
                            <p>Membership</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                        <a href="membership_master.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <?php
                            $query = "SELECT COUNT(*) AS total FROM product_master";
                            $result = $conn->query($query);
                            $data = $result->fetch(PDO::FETCH_ASSOC);
                            $total = $data['total'];
                            ?>
                            <h3><?= $total; ?></h3>
                            <p>Product</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                        </div>
                        <a href="product_master.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
            </div>
            <!-- /.row -->

            <h3 class="m-0">Current Month <?php echo date("F Y"); ?> </h3>
            <br>

            <div class="row">
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <?php
                            $month = date('n');
                            $year = date('Y');

                            $query = "SELECT COUNT(DISTINCT custid) FROM invoice WHERE MONTH(adddate) = ".$month." AND YEAR(adddate) = ".$year;
                            $result = $conn->query($query);
                            $data = $result->fetch(PDO::FETCH_ASSOC);
                            $total = $data['COUNT(DISTINCT custid)'];
                            ?>
                            <h3><?= $total; ?></h3>
                            <p>Customer Count</p>
                        </div>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-success">
                        <div class="inner">
                            <?php
                            $query = "SELECT SUM(totalServicePrice),SUM(totalProductsPrice) FROM invoice WHERE MONTH(adddate) = ".$month." AND YEAR(adddate) = ".$year;
                            $result = $conn->query($query);
                            $data = $result->fetch(PDO::FETCH_ASSOC);
                            $totalService = $data['SUM(totalServicePrice)'];
                            $totalProducts = $data['SUM(totalProductsPrice)'];
                            $total = $totalService + $totalProducts;
                            ?>
                            <h3>Rs.<?= $total; ?></h3>
                            <p>Invoice Total</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

    <!-- Appointment Table -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3><b>Appointment from Website</b></h3>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Appointment ID</th>
                                        <th>Customer Name</th>
                                        <th>Appointment Date</th>
                                        <th>Service</th>
                                        <th>Note</th>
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
                                                <td>{$row['note']}</td>
                                                <td>
                                                    <form method='POST' action=''>
                                                        <input type='hidden' name='appointment_id' value='{$row['appointment_id']}'>
                                                        <button type='submit' name='submit_delete' class='btn btn-danger'>Delete</button>
                                                    </form>
                                                </td>
                                                <td><a href='appointment_master.php?appointment_id={$row['appointment_id']}'><button class='btn btn-info' type='button'>Assign Employee</button></a>
                                                </td>
                                            </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--Customer reminder with Enhanced WhatsApp Integration -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3><b>Customer Reminders (Last Month Visit Analysis)</b></h3>
                            <h5>
                                <b style='color:red;'>(RED : No Visit)</b>, 
                                <b style='color:YELLOW;background-color: black;'>(YELLOW : 1 Visit)</b>, 
                                <b style='color:ORANGE;'>(ORANGE: 2 Visit)</b>, 
                                <b style='color:GREEN;'>(GREEN : 3+ Visits)</b>
                            </h5>
                        </div>
                        <div class="card-body">
                            <table id="example2" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Customer ID</th>
                                        <th>Customer Name</th>
                                        <th>Mobile Number</th>
                                        <th>Gender</th>
                                        <th>Visit Status</th>
                                        <th>Last Visit</th>
                                        <th>WhatsApp Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $querys = "SELECT * FROM customer_master where status = '0' ORDER BY full_name";
                                    $resultst = $conn->query($querys);

                                    while ($rows = $resultst->fetch(PDO::FETCH_ASSOC)) {
                                        $cust_id = $rows['id'];
                                        
                                        // Get visit count for last month
                                        $sql_cust_info = "SELECT COUNT(`invoiceid`) as totalvisit FROM invoice WHERE `custid`='$cust_id' AND MONTH(`adddate`) = MONTH(CURRENT_DATE - INTERVAL 1 MONTH)";
                                        $results = $conn->query($sql_cust_info);
                                        $datas = $results->fetch(PDO::FETCH_ASSOC);
                                        $totalvisit = $datas['totalvisit'];
                                        
                                        // Get last visit date
                                        $lastVisitQuery = "SELECT MAX(adddate) as last_visit FROM invoice WHERE custid = '$cust_id'";
                                        $lastVisitResult = $conn->query($lastVisitQuery);
                                        $lastVisitData = $lastVisitResult->fetch(PDO::FETCH_ASSOC);
                                        $lastVisit = $lastVisitData['last_visit'] ? date('d-m-Y', strtotime($lastVisitData['last_visit'])) : 'Never';
                                        
                                        echo "<tr>
                                                <td>{$rows['id']}</td>
                                                <td>{$rows['full_name']}</td>
                                                <td>{$rows['mobile_number']}</td>
                                                <td>{$rows['gender']}</td>";
                                                
                                        if($totalvisit == '0') {
                                            echo "<td><button style='background-color: red; color: white;' class='btn btn-sm'><b>NO VISIT</b></button></td>";
                                        } else if($totalvisit == '1') {
                                            echo "<td><button style='background-color: yellow; color: black;' class='btn btn-sm'><b>1 VISIT</b></button></td>";
                                        } else if($totalvisit == '2') {
                                            echo "<td><button style='background-color: orange; color: white;' class='btn btn-sm'><b>2 VISITS</b></button></td>";
                                        } else {
                                            echo "<td><button style='background-color: green; color: white;' class='btn btn-sm'><b>{$totalvisit} VISITS</b></button></td>";
                                        }
                                        
                                        echo "<td>$lastVisit</td>";
                                        
                                        echo "<td>
                                            <form method='POST' action='' style='display:inline;'>
                                                <input type='hidden' name='id' value='{$rows['id']}'>
                                                <input type='hidden' name='mobile' value='{$rows['mobile_number']}'>
                                                <input type='hidden' name='customer_name' value='{$rows['full_name']}'>
                                                <button type='submit' name='submit_remind' class='btn btn-sm btn-success' title='Send WhatsApp Reminder'>
                                                    <i class='fab fa-whatsapp'></i> SEND REMINDER
                                                </button>
                                            </form>
                                        </td>
                                    </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WhatsApp Message History -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header" style="background-color: #DCF8C6;">
                            <h3><b><i class="fas fa-history"></i> Recent WhatsApp Messages</b></h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Customer</th>
                                        <th>Mobile</th>
                                        <th>Message Type</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // First, try to get messages from database table
                                    $dbMessages = array();
                                    $logQuery = "SELECT wml.*, cm.full_name 
                                               FROM whatsapp_message_log wml 
                                               LEFT JOIN customer_master cm ON wml.customer_id = cm.id 
                                               WHERE DATE(wml.sent_at) = CURDATE() 
                                               ORDER BY wml.sent_at DESC 
                                               LIMIT 50";
                                    try {
                                        $logResult = $conn->query($logQuery);
                                        while($logRow = $logResult->fetch(PDO::FETCH_ASSOC)) {
                                            $dbMessages[] = $logRow;
                                        }
                                    } catch(Exception $e) {
                                        // Table doesn't exist
                                    }
                                    
                                    // Also read from log file to get all messages
                                    $logFile = __DIR__ . '/logs/whatsapp_send.log';
                                    $fileMessages = array();
                                    
                                    $todayDate = date('Y-m-d');

                                    if(file_exists($logFile)) {
                                        $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                                        $lines = array_reverse($lines); // Most recent first
                                        
                                        foreach($lines as $line) {
                                            // Parse log entries
                                            if(preg_match('/\[(.*?)\] (.*)/', $line, $matches)) {
                                                $timestamp = $matches[1];
                                                $message = $matches[2];
                                                
                                                // Extract details from different message types
                                                $entryDate = substr($timestamp, 0, 10);
                                                if($entryDate !== $todayDate) {
                                                    continue;
                                                }

                                                if(strpos($message, 'sendWhatsAppInvoiceDirectLink') !== false) {
                                                    preg_match('/invoiceId=(\d+).*mobile=([\d]+).*name=(.*?) date=(.*)/', $message, $details);
                                                    if(count($details) >= 4) {
                                                        $fileMessages[] = array(
                                                            'timestamp' => $timestamp,
                                                            'type' => 'Invoice Link',
                                                            'mobile' => $details[2],
                                                            'name' => $details[3],
                                                            'invoice_id' => $details[1],
                                                            'status' => (strpos($message, 'result: http=200') !== false) ? 'sent' : 'processing'
                                                        );
                                                    }
                                                } elseif(strpos($message, 'sendPDFBillWithFile') !== false) {
                                                    preg_match('/invoiceId=(\d+).*mobile=([\d-]+).*http=(\d+)/', $message, $details);
                                                    if(count($details) >= 3) {
                                                        $fileMessages[] = array(
                                                            'timestamp' => $timestamp,
                                                            'type' => 'PDF Bill',
                                                            'mobile' => str_replace('-', '', $details[2]),
                                                            'name' => 'Customer',
                                                            'invoice_id' => $details[1],
                                                            'status' => ($details[3] == '200') ? 'sent' : 'failed'
                                                        );
                                                    }
                                                } elseif(strpos($message, 'sendWhatsAppMessage') !== false) {
                                                    preg_match('/type=(.*?) mobile=([\d]+) name=(.*)/', $message, $details);
                                                    if(count($details) >= 3) {
                                                        $fileMessages[] = array(
                                                            'timestamp' => $timestamp,
                                                            'type' => ucfirst(str_replace('_', ' ', $details[1])),
                                                            'mobile' => $details[2],
                                                            'name' => $details[3],
                                                            'invoice_id' => '',
                                                            'status' => (strpos($message, 'result: http=200') !== false) ? 'sent' : 'processing'
                                                        );
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    
                                    // Display messages from database first, then file logs
                                    $displayCount = 0;
                                    $maxDisplay = 100;
                                    
                                    // Display database messages
                                    foreach($dbMessages as $logRow) {
                                        if($displayCount >= $maxDisplay) break;
                                        $statusColor = $logRow['status'] == 'sent' ? 'success' : 'danger';
                                        echo "<tr>
                                                <td>".date('d-m-Y H:i', strtotime($logRow['sent_at']))."</td>
                                                <td>{$logRow['full_name']}</td>
                                                <td>{$logRow['mobile']}</td>
                                                <td>".ucfirst(str_replace('_', ' ', $logRow['message_type']))."</td>
                                                <td><span class='badge badge-{$statusColor}'>".strtoupper($logRow['status'])."</span></td>
                                            </tr>";
                                        $displayCount++;
                                    }
                                    
                                    // Display file log messages
                                    foreach($fileMessages as $msg) {
                                        if($displayCount >= $maxDisplay) break;
                                        $statusColor = $msg['status'] == 'sent' ? 'success' : 'warning';
                                        $displayType = $msg['type'];
                                        if(!empty($msg['invoice_id'])) {
                                            $displayType .= " (Invoice #{$msg['invoice_id']})";
                                        }
                                        echo "<tr>
                                                <td>".date('d-m-Y H:i', strtotime($msg['timestamp']))."</td>
                                                <td>{$msg['name']}</td>
                                                <td>{$msg['mobile']}</td>
                                                <td>{$displayType}</td>
                                                <td><span class='badge badge-{$statusColor}'>".strtoupper($msg['status'])."</span></td>
                                            </tr>";
                                        $displayCount++;
                                    }
                                    
                                    // If no messages found
                                    if($displayCount == 0) {
                                        echo "<tr><td colspan='5' class='text-center text-muted'>No WhatsApp messages found. Start sending messages to see them here.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Stock Table -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3><b>Product Stock</b></h3>
                        </div>
                        <div class="card-body">
                            <table id="example3" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Product Name</th>
                                        <th>Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM product_master";
                                    $result = $conn->query($query);

                                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                        $sql_pro_info = "SELECT * FROM `stcokinfo` WHERE product_id = '".$row['product_id']."' order by stcokid desc limit 1";
                                        $STHproInfo = $conn->query($sql_pro_info);
                                        $STHproInfo->setFetchMode(PDO::FETCH_ASSOC);
                                        $rowproInfo = $STHproInfo->fetch();

                                        echo "<tr>
                                                <td>{$row['product_id']}</td>
                                                <td>{$row['product_name']}</td>";
                                        if ($rowproInfo) {
                                           echo "<td>{$rowproInfo['totalqty']}</td>";
                                        } else { 
                                            echo "<td class='text-muted'>NULL</td>"; 
                                        }
                                        echo "</tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /.content-wrapper -->

<script>
// Add JavaScript for customer count preview
document.addEventListener('DOMContentLoaded', function() {
    const targetGroupSelect = document.querySelector('select[name="target_group"]');
    const customerCountDiv = document.getElementById('customer-count');
    
    targetGroupSelect.addEventListener('change', function() {
        // You can add AJAX call here to get actual count
        const selectedOption = this.options[this.selectedIndex].text;
        customerCountDiv.innerHTML = '<span class="text-info">Selected: ' + selectedOption + '</span>';
    });
});
</script>

<?php include("footer.php"); ?>
