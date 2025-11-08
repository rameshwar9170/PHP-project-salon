<?php
require_once 'WhatsAppService.php';

$whatsappService = new WhatsAppService();

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'test_message') {
        // Get employee data
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM employee_master WHERE employee_id = ?");
        $stmt->execute([$_POST['employee_id']]);
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($employee) {
            $result = $whatsappService->sendBirthdayMessage($employee);
            if ($result['success']) {
                $message = "Test message sent successfully to {$employee['employee_name']}!";
                $messageType = "success";
            } else {
                $message = "Failed to send test message: " . $result['error'];
                $messageType = "error";
            }
        }
    }
}

// Get all employees with birthdays
$pdo = getDBConnection();
$stmt = $pdo->query("
    SELECT 
        employee_id,
        employee_name, 
        contact, 
        date_of_birth,
        designation,
        CASE 
            WHEN DATE_FORMAT(date_of_birth, '%m-%d') >= DATE_FORMAT(CURDATE(), '%m-%d')
            THEN DATEDIFF(
                STR_TO_DATE(CONCAT(YEAR(CURDATE()), '-', DATE_FORMAT(date_of_birth, '%m-%d')), '%Y-%m-%d'),
                CURDATE()
            )
            ELSE DATEDIFF(
                STR_TO_DATE(CONCAT(YEAR(CURDATE()) + 1, '-', DATE_FORMAT(date_of_birth, '%m-%d')), '%Y-%m-%d'),
                CURDATE()
            )
        END as days_until_birthday
    FROM employee_master 
    WHERE date_of_birth IS NOT NULL 
    AND contact IS NOT NULL 
    AND contact != ''
    ORDER BY days_until_birthday ASC, employee_name ASC
");
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get today's birthday employees
$todaysBirthdays = $whatsappService->getTodaysBirthdays();

// Get upcoming birthdays (next 30 days)
$upcomingBirthdays = array_filter($employees, function($emp) {
    return $emp['days_until_birthday'] <= 30;
});

// Get recent birthday logs
$stmt = $pdo->query("
    SELECT bl.*, em.employee_name, em.contact 
    FROM birthday_logs bl 
    JOIN employee_master em ON bl.employee_id = em.employee_id 
    ORDER BY bl.sent_date DESC, bl.created_at DESC 
    LIMIT 10
");
$recentLogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Birthday Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .birthday-card {
            border-left: 4px solid #28a745;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        .today-birthday {
            border-left-color: #dc3545;
            background: linear-gradient(135deg, #fff5f5 0%, #ffe6e6 100%);
        }
        .upcoming-birthday {
            border-left-color: #ffc107;
            background: linear-gradient(135deg, #fffbf0 0%, #fff3cd 100%);
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .employee-card {
            transition: transform 0.2s;
        }
        .employee-card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">
                    <i class="fas fa-birthday-cake text-primary"></i>
                    Employee Birthday Manager
                </h1>
                <p class="text-center text-muted">Automatic WhatsApp birthday wishes for your employees at 4:30 PM daily</p>
            </div>
        </div>

        <?php if ($message): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <h3><?php echo count($employees); ?></h3>
                        <p class="mb-0">Total Employees</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body text-center">
                        <h3><?php echo count($todaysBirthdays); ?></h3>
                        <p class="mb-0">Today's Birthdays</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h3><?php echo count($upcomingBirthdays); ?></h3>
                        <p class="mb-0">Upcoming (30 days)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h3>4:30 PM</h3>
                        <p class="mb-0">Daily Check Time</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Today's Birthdays -->
            <?php if (!empty($todaysBirthdays)): ?>
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5><i class="fas fa-birthday-cake"></i> Today's Birthdays (<?php echo date('d M Y'); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($todaysBirthdays as $employee): ?>
                            <div class="col-md-6 mb-3">
                                <div class="birthday-card today-birthday p-3 rounded employee-card">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">
                                                <i class="fas fa-user text-danger"></i>
                                                <?php echo htmlspecialchars($employee['employee_name']); ?>
                                            </h6>
                                            <small class="text-muted">
                                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($employee['contact']); ?>
                                            </small><br>
                                            <small class="text-muted">
                                                <i class="fas fa-briefcase"></i> <?php echo htmlspecialchars($employee['designation']); ?>
                                            </small><br>
                                            <small class="text-info">
                                                <i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($employee['date_of_birth'])); ?>
                                            </small>
                                        </div>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="test_message">
                                            <input type="hidden" name="employee_id" value="<?php echo $employee['employee_id']; ?>">
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-paper-plane"></i> Send Wish
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Quick Actions -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="fas fa-tools"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="scheduler.php?force=true" class="btn btn-warning w-100 mb-2" target="_blank">
                            <i class="fas fa-play"></i> Run Birthday Check Now
                        </a>
                        <a href="../admin/employee_master.php" class="btn btn-info w-100 mb-2">
                            <i class="fas fa-users"></i> Manage Employees
                        </a>
                        <a href="logs/" class="btn btn-secondary w-100" target="_blank">
                            <i class="fas fa-file-alt"></i> View Logs
                        </a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5><i class="fas fa-history"></i> Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentLogs)): ?>
                            <p class="text-muted">No birthday messages sent yet.</p>
                        <?php else: ?>
                            <?php foreach ($recentLogs as $log): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                                <div>
                                    <small class="fw-bold"><?php echo htmlspecialchars($log['employee_name']); ?></small><br>
                                    <small class="text-muted"><?php echo date('d M Y', strtotime($log['sent_date'])); ?></small>
                                </div>
                                <span class="badge bg-<?php echo $log['status'] === 'sent' ? 'success' : 'danger'; ?>">
                                    <?php echo ucfirst($log['status']); ?>
                                </span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- All Employees -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-users"></i> All Employees with Birthdays</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($employees)): ?>
                            <p class="text-muted text-center">No employees found with birthday information.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Employee</th>
                                            <th>Contact</th>
                                            <th>Designation</th>
                                            <th>Birthday</th>
                                            <th>Days Until</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($employees as $employee): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($employee['employee_name']); ?></strong>
                                            </td>
                                            <td><?php echo htmlspecialchars($employee['contact']); ?></td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <?php echo htmlspecialchars($employee['designation']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d', strtotime($employee['date_of_birth'])); ?></td>
                                            <td>
                                                <?php if ($employee['days_until_birthday'] == 0): ?>
                                                    <span class="badge bg-danger">Today!</span>
                                                <?php elseif ($employee['days_until_birthday'] <= 7): ?>
                                                    <span class="badge bg-warning"><?php echo $employee['days_until_birthday']; ?> days</span>
                                                <?php else: ?>
                                                    <?php echo $employee['days_until_birthday']; ?> days
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="action" value="test_message">
                                                    <input type="hidden" name="employee_id" value="<?php echo $employee['employee_id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Send Test Message">
                                                        <i class="fas fa-paper-plane"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
