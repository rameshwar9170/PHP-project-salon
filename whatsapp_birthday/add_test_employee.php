<?php
require_once 'config.php';

echo "<h1>Add Test Employee for Demo</h1>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = getDBConnection();
        
        $name = $_POST['name'];
        $contact = $_POST['contact'];
        $birthday = $_POST['birthday'];
        $designation = $_POST['designation'];
        
        $stmt = $pdo->prepare("
            INSERT INTO employee_master 
            (employee_name, contact, date_of_birth, designation, add_date) 
            VALUES (?, ?, ?, ?, CURDATE())
        ");
        
        if ($stmt->execute([$name, $contact, $birthday, $designation])) {
            echo "<div class='alert alert-success'>✅ Test employee added successfully!</div>";
            echo "<p><strong>Now go to:</strong> <a href='employee_birthday_dashboard.php'>Employee Birthday Dashboard</a></p>";
        } else {
            echo "<div class='alert alert-danger'>❌ Failed to add employee</div>";
        }
        
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>❌ Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Test Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5>🎂 Add Test Employee for Birthday Demo</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Employee Name</label>
                                <input type="text" name="name" class="form-control" value="Demo Employee" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">WhatsApp Number</label>
                                <input type="text" name="contact" class="form-control" value="917020181674" required>
                                <small class="text-muted">Use your WhatsApp number to receive the test message</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Birthday</label>
                                <input type="date" name="birthday" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                <small class="text-muted">Set to today's date (<?php echo date('Y-m-d'); ?>) for testing</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Designation</label>
                                <select name="designation" class="form-control" required>
                                    <option value="worker">Worker</option>
                                    <option value="accountant">Accountant</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                🎉 Add Test Employee
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="mt-3 text-center">
                    <a href="employee_birthday_dashboard.php" class="btn btn-success">
                        📊 View Dashboard
                    </a>
                    <a href="scheduler.php?force=true" class="btn btn-warning" target="_blank">
                        🚀 Run Scheduler
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
