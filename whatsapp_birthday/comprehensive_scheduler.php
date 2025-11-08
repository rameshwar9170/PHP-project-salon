<?php
require_once 'ComprehensiveBirthdayService.php';

/**
 * Comprehensive Birthday Scheduler - Sends to ALL users at 9 AM
 * Includes: Employees, Customers, Appointment Customers
 */

// Log file for scheduler activities
$logFile = __DIR__ . '/logs/comprehensive_scheduler.log';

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
    writeLog("Comprehensive Birthday Scheduler started");
    
    if (!shouldRunBirthdayCheck()) {
        writeLog("Not the right time for birthday check. Current time: " . date('H:i') . ", Scheduled: " . sprintf('%02d:%02d', BIRTHDAY_CHECK_HOUR, BIRTHDAY_CHECK_MINUTE));
        exit("Not the right time for birthday check.\n");
    }
    
    writeLog("Starting comprehensive birthday check process for ALL users");
    
    $birthdayService = new ComprehensiveBirthdayService();
    
    // Get statistics first
    $stats = $birthdayService->getBirthdayStatistics();
    writeLog("Birthday Statistics - Employees: {$stats['employees']}, Customers: {$stats['customers']}, Appointment Customers: {$stats['appointment_customers']}, Total Unique: {$stats['total_unique']}");
    
    // Process all birthdays
    $results = $birthdayService->processAllTodaysBirthdays();
    
    $totalPeople = count($results);
    $successCount = 0;
    $failureCount = 0;
    
    foreach ($results as $result) {
        $person = $result['person'];
        $sendResult = $result['result'];
        
        if ($sendResult['success']) {
            $successCount++;
            writeLog("SUCCESS: Birthday message sent to {$person['name']} ({$person['phone']}) - Type: {$person['type']}");
        } else {
            $failureCount++;
            writeLog("FAILURE: Failed to send birthday message to {$person['name']} ({$person['phone']}) - Type: {$person['type']} - Error: {$sendResult['error']}");
        }
    }
    
    writeLog("Comprehensive birthday check completed. Total: $totalPeople, Success: $successCount, Failures: $failureCount");
    
    // Output summary for manual runs
    if (isset($_GET['force']) || php_sapi_name() === 'cli') {
        echo "🎉 Comprehensive Birthday Check Summary:\n";
        echo "=====================================\n";
        echo "📊 Statistics:\n";
        echo "- Employees with birthdays today: {$stats['employees']}\n";
        echo "- Customers with birthdays today: {$stats['customers']}\n";
        echo "- Appointment customers with birthdays today: {$stats['appointment_customers']}\n";
        echo "- Total unique people: {$stats['total_unique']}\n\n";
        
        echo "📱 Message Results:\n";
        echo "- Total messages attempted: $totalPeople\n";
        echo "- Messages sent successfully: $successCount\n";
        echo "- Failed messages: $failureCount\n\n";
        
        if ($totalPeople > 0) {
            echo "📋 Detailed Results:\n";
            foreach ($results as $result) {
                $person = $result['person'];
                $sendResult = $result['result'];
                $status = $sendResult['success'] ? '✅ SUCCESS' : '❌ FAILED';
                $typeIcon = $person['type'] === 'employee' ? '👨‍💼' : ($person['type'] === 'customer' ? '👤' : '📅');
                echo "- $typeIcon {$person['name']} ({$person['phone']}) [{$person['type']}]: $status\n";
            }
        } else {
            echo "ℹ️  No birthdays found today across all user types.\n";
        }
        
        echo "\n⏰ Next automatic check: Tomorrow at " . sprintf('%02d:%02d', BIRTHDAY_CHECK_HOUR, BIRTHDAY_CHECK_MINUTE) . "\n";
    }
    
} catch (Exception $e) {
    $errorMessage = "Comprehensive Scheduler error: " . $e->getMessage();
    writeLog($errorMessage);
    error_log($errorMessage);
    
    if (isset($_GET['force']) || php_sapi_name() === 'cli') {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}

writeLog("Comprehensive Birthday Scheduler finished");
?>
