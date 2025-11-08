<?php
include("../db/db.php");
include("header.php");

// Handle date range selection
if (isset($_POST['from_date']) && isset($_POST['to_date'])) {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];

    try {
        $sql = "SELECT * FROM attendance_master WHERE date BETWEEN :from_date AND :to_date";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':from_date', $from_date);
        $stmt->bindParam(':to_date', $to_date);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC); 
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
        $result = array(); // Set $result to empty array on error
    }

} else {
    $result = array(); 
}
?>

<body>
<div class="wrapper">
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Employee Attendance Report</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Attendance Report</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Filter by Date Range</h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="from_date">From Date:</label>
                                            <input type="date" class="form-control" id="from_date" name="from_date">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="to_date">To Date:</label>
                                            <input type="date" class="form-control" id="to_date" name="to_date">
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top:2%;">
                                        <button type="submit" class="btn btn-primary">Search</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Employee Attendance Status</h3>
                            </div>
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($result)) { // Display table only if $result has data
                                            foreach ($result as $row) {
                                                // Determine the class based on attendance status
                                                $class = '';
                                                if ($row['attend'] == 'Present') {
                                                    $class = 'bg-success text-white'; // Green for present
                                                } elseif ($row['attend'] == 'Absent') {
                                                    $class = 'bg-danger text-white'; // Red for absent
                                                } elseif ($row['attend'] == 'Leave') {
                                                    $class = 'bg-warning text-dark'; // Yellow for leave
                                                }

                                                echo "<tr class='{$class}'>";
                                                echo "<td>" . getemployee_name($conn, $row["employee_id"]) . "</td>";
                                                echo "<td>{$row['date']}</td>";
                                                echo "<td>{$row['attend']}</td>";
                                                echo "<td>{$row['checkin']}</td>";
                                                echo "<td>{$row['checkout']}</td>";
                                                echo "<td>{$row['leavetype']}</td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            // Display a message if no data is found
                                            echo "<tr><td colspan='6'>No records found.</td></tr>"; 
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
</div>
<?php include ("footer.php"); ?>