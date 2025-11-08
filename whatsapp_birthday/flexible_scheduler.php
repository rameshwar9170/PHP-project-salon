<?php
require_once 'WhatsAppService.php';

$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $whatsappService = new WhatsAppService();
        
        switch ($_POST['action']) {
            case 'send_now':
                // Send birthday messages immediately
                $results = $whatsappService->processTodaysBirthdays();
                
                $totalEmployees = count($results);
                $successCount = 0;
                $failureCount = 0;
                
                foreach ($results as $result) {
                    if ($result['result']['success']) {
                        $successCount++;
                    } else {
                        $failureCount++;
                    }
                }
                
                if ($totalEmployees > 0) {
                    $message = "Messages sent! Total: $totalEmployees, Success: $successCount, Failed: $failureCount";
                    $messageType = $successCount > 0 ? 'success' : 'warning';
                } else {
                    $message = "No employees with birthdays today to send messages to.";
                    $messageType = 'info';
                }
                break;
                
            case 'schedule_time':
                // Update the scheduled time
                $newHour = (int)$_POST['schedule_hour'];
                $newMinute = (int)$_POST['schedule_minute'];
                
                // Update config file
                $configContent = file_get_contents('config.php');
                $configContent = preg_replace(
                    "/define\('BIRTHDAY_CHECK_HOUR', \d+\);/", 
                    "define('BIRTHDAY_CHECK_HOUR', $newHour);", 
                    $configContent
                );
                $configContent = preg_replace(
                    "/define\('BIRTHDAY_CHECK_MINUTE', \d+\);/", 
                    "define('BIRTHDAY_CHECK_MINUTE', $newMinute);", 
                    $configContent
                );
                
                if (file_put_contents('config.php', $configContent)) {
                    $timeStr = sprintf('%02d:%02d', $newHour, $newMinute);
                    $message = "Scheduled time updated to $timeStr successfully!";
                    $messageType = 'success';
                } else {
                    $message = "Failed to update scheduled time.";
                    $messageType = 'error';
                }
                break;
        }
    }
}

// Get current settings
$currentHour = BIRTHDAY_CHECK_HOUR;
$currentMinute = BIRTHDAY_CHECK_MINUTE;

// Get today's birthday employees
$whatsappService = new WhatsAppService();
$todaysBirthdays = $whatsappService->getTodaysBirthdays();

// Get all employees with birthdays in next 7 days for testing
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
    HAVING days_until_birthday <= 7
    ORDER BY days_until_birthday ASC
");
$upcomingEmployees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flexible Birthday Scheduler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .time-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .birthday-card {
            border-left: 4px solid #28a745;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        .today-birthday {
            border-left-color: #dc3545;
            background: linear-gradient(135deg, #fff5f5 0%, #ffe6e6 100%);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">
                    <i class="fas fa-clock text-primary"></i>
                    Flexible Birthday Scheduler
                </h1>
                <p class="text-center text-muted">Send birthday messages anytime or schedule for automatic delivery</p>
            </div>
        </div>

        <?php if ($message): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : ($messageType === 'error' ? 'danger' : ($messageType === 'warning' ? 'warning' : 'info')); ?> alert-dismissible fade show">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row">
            <!-- Current Schedule & Instant Send -->
            <div class="col-md-6 mb-4">
                <div class="card time-card">
                    <div class="card-header">
                        <h5><i class="fas fa-clock"></i> Current Schedule</h5>
                    </div>
                    <div class="card-body text-center">
                        <h2><?php echo sprintf('%02d:%02d', $currentHour, $currentMinute); ?></h2>
                        <p class="mb-3">Daily automatic check time</p>
                        
                        <form method="POST" class="mb-3">
                            <input type="hidden" name="action" value="send_now">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-paper-plane"></i> Send Birthday Messages Now
                            </button>
                        </form>
                        
                        <small>Sends messages to all employees with birthdays today</small>
                    </div>
                </div>

                <!-- Change Schedule Time -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5><i class="fas fa-cog"></i> Change Schedule Time</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="schedule_time">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Hour (24-hour format)</label>
                                    <select name="schedule_hour" class="form-control" required>
                                        <?php for ($h = 0; $h <= 23; $h++): ?>
                                            <option value="<?php echo $h; ?>" <?php echo $h == $currentHour ? 'selected' : ''; ?>>
                                                <?php echo sprintf('%02d', $h); ?>:00 (<?php echo $h == 0 ? '12 AM' : ($h < 12 ? $h . ' AM' : ($h == 12 ? '12 PM' : ($h - 12) . ' PM')); ?>)
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Minute</label>
                                    <select name="schedule_minute" class="form-control" required>
                                        <?php for ($m = 0; $m <= 59; $m += 15): ?>
                                            <option value="<?php echo $m; ?>" <?php echo $m == $currentMinute ? 'selected' : ''; ?>>
                                                <?php echo sprintf('%02d', $m); ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 mt-3">
                                <i class="fas fa-save"></i> Update Schedule Time
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Today's Birthdays & Upcoming -->
            <div class="col-md-6">
                <!-- Today's Birthdays -->
                <div class="card mb-3">
                    <div class="card-header bg-danger text-white">
                        <h5><i class="fas fa-birthday-cake"></i> Today's Birthdays (<?php echo count($todaysBirthdays); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($todaysBirthdays)): ?>
                            <p class="text-muted">No employees have birthdays today.</p>
                            <small>Add a test employee with today's date to test the system.</small>
                        <?php else: ?>
                            <?php foreach ($todaysBirthdays as $employee): ?>
                            <div class="birthday-card today-birthday p-3 mb-2 rounded">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($employee['employee_name']); ?></h6>
                                        <small class="text-muted"><?php echo htmlspecialchars($employee['contact']); ?></small><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($employee['designation']); ?></small>
                                    </div>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="action" value="send_individual">
                                        <input type="hidden" name="employee_id" value="<?php echo $employee['employee_id']; ?>">
                                        <span class="badge bg-success">Ready to Send</span>
                                    </form>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Upcoming Birthdays -->
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5><i class="fas fa-calendar-alt"></i> Upcoming Birthdays (Next 7 Days)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($upcomingEmployees)): ?>
                            <p class="text-muted">No upcoming birthdays in the next 7 days.</p>
                        <?php else: ?>
                            <?php foreach ($upcomingEmployees as $employee): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                                <div>
                                    <strong><?php echo htmlspecialchars($employee['employee_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo date('M d', strtotime($employee['date_of_birth'])); ?></small>
                                </div>
                                <span class="badge bg-<?php echo $employee['days_until_birthday'] == 0 ? 'danger' : ($employee['days_until_birthday'] <= 3 ? 'warning' : 'secondary'); ?>">
                                    <?php echo $employee['days_until_birthday'] == 0 ? 'Today!' : $employee['days_until_birthday'] . ' days'; ?>
                                </span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-tools"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <a href="employee_birthday_dashboard.php" class="btn btn-info w-100">
                                    <i class="fas fa-users"></i> Employee Dashboard
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="add_test_employee.php" class="btn btn-secondary w-100">
                                    <i class="fas fa-user-plus"></i> Add Test Employee
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="test_employee_system.php" class="btn btn-success w-100">
                                    <i class="fas fa-check-circle"></i> System Test
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="logs/" class="btn btn-dark w-100" target="_blank">
                                    <i class="fas fa-file-alt"></i> View Logs
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
