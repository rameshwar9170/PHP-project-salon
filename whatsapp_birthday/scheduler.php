<?php
require_once 'WhatsAppService.php';

/**
 * Birthday Scheduler - This file should be run daily at 9 AM
 * Can be executed via cron job or Windows Task Scheduler
 */

// Log file for scheduler activities
$logFile = __DIR__ . '/logs/scheduler.log';

// Ensure logs directory exists
if (!is_dir(__DIR__ . '/logs')) {
    mkdir(__DIR__ . '/logs', 0755, true);
}

function writeLog($message) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND | LOCK_EX);
}

function shouldRunBirthdayCheck() {
    $currentHour = (int)date('H');
    $currentMinute = (int)date('i');
    
    // Check if current time is within the birthday check window (9:00 AM ± 30 minutes)
    if ($currentHour == BIRTHDAY_CHECK_HOUR && $currentMinute >= (BIRTHDAY_CHECK_MINUTE - 30) && $currentMinute <= (BIRTHDAY_CHECK_MINUTE + 30)) {
        return true;
    }
    
    // Also allow manual execution
    if (isset($_GET['force']) && $_GET['force'] === 'true') {
        return true;
    }
    
    return false;
}

// Main execution
try {
    writeLog("Scheduler started");
    
    if (!shouldRunBirthdayCheck()) {
        writeLog("Not the right time for birthday check. Current time: " . date('H:i'));
        exit("Not the right time for birthday check.\n");
    }
    
    writeLog("Starting employee birthday check process");
    
    $whatsappService = new WhatsAppService();
    $results = $whatsappService->processTodaysBirthdays();
    
    $totalEmployees = count($results);
    $successCount = 0;
    $failureCount = 0;
    
    foreach ($results as $result) {
        $employee = $result['employee'];
        $sendResult = $result['result'];
        
        if ($sendResult['success']) {
            $successCount++;
            writeLog("SUCCESS: Birthday message sent to {$employee['employee_name']} ({$employee['contact']})");
        } else {
            $failureCount++;
            writeLog("FAILURE: Failed to send birthday message to {$employee['employee_name']} ({$employee['contact']}) - {$sendResult['error']}");
        }
    }
    
    writeLog("Employee birthday check completed. Total: $totalEmployees, Success: $successCount, Failures: $failureCount");
    
    // Output summary for manual runs
    if (isset($_GET['force']) || php_sapi_name() === 'cli') {
        echo "Employee Birthday Check Summary:\n";
        echo "Total employees: $totalEmployees\n";
        echo "Messages sent successfully: $successCount\n";
        echo "Failed messages: $failureCount\n";
        
        if ($totalEmployees > 0) {
            echo "\nDetails:\n";
            foreach ($results as $result) {
                $employee = $result['employee'];
                $sendResult = $result['result'];
                $status = $sendResult['success'] ? 'SUCCESS' : 'FAILED';
                echo "- {$employee['employee_name']} ({$employee['contact']}): $status\n";
            }
        }
    }
    
} catch (Exception $e) {
    $errorMessage = "Scheduler error: " . $e->getMessage();
    writeLog($errorMessage);
    error_log($errorMessage);
    
    if (isset($_GET['force']) || php_sapi_name() === 'cli') {
        echo "Error: " . $e->getMessage() . "\n";
    }
}

writeLog("Scheduler finished");
?>
