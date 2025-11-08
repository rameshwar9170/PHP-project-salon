<?php
require_once 'ComprehensiveBirthdayService.php';

/**
 * Dual Message Birthday Scheduler
 * 9:00 AM - Birthday Greeting Messages
 * 9:01 AM - Birthday Offer Messages
 */

// Log file for scheduler activities
$logFile = __DIR__ . '/logs/dual_message_scheduler.log';

// Ensure logs directory exists
if (!is_dir(__DIR__ . '/logs')) {
    mkdir(__DIR__ . '/logs', 0755, true);
}

function writeLog($message) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND | LOCK_EX);
}

function shouldRunBirthdayGreeting() {
    $currentHour = (int)date('H');
    $currentMinute = (int)date('i');
    
    // Check if current time is exactly 9:00 AM (or within 1 minute)
    if ($currentHour == BIRTHDAY_CHECK_HOUR && 
        $currentMinute >= BIRTHDAY_CHECK_MINUTE && 
        $currentMinute <= (BIRTHDAY_CHECK_MINUTE + 1)) {
        return true;
    }
    
    // Allow manual execution anytime
    if (isset($_GET['force']) && ($_GET['force'] === 'greeting' || $_GET['force'] === 'both')) {
        return true;
    }
    
    return false;
}

function shouldRunBirthdayOffer() {
    $currentHour = (int)date('H');
    $currentMinute = (int)date('i');
    
    // Check if current time is exactly 9:01 AM (or within 1 minute)
    if ($currentHour == BIRTHDAY_OFFER_CHECK_HOUR && 
        $currentMinute >= BIRTHDAY_OFFER_CHECK_MINUTE && 
        $currentMinute <= (BIRTHDAY_OFFER_CHECK_MINUTE + 1)) {
        return true;
    }
    
    // Allow manual execution anytime
    if (isset($_GET['force']) && ($_GET['force'] === 'offer' || $_GET['force'] === 'both')) {
        return true;
    }
    
    return false;
}

function hasTodaysBirthdays() {
    $birthdayService = new ComprehensiveBirthdayService();
    $stats = $birthdayService->getBirthdayStatistics();
    return $stats['total_unique'] > 0;
}

// Main execution
try {
    writeLog("Dual Message Birthday Scheduler started");
    
    $birthdayService = new ComprehensiveBirthdayService();
    $messagesSent = false;
    
    // Check for birthday greeting time (9:00 AM) - only if there are birthdays today
    if (shouldRunBirthdayGreeting()) {
        if (!hasTodaysBirthdays()) {
            writeLog("No birthdays today - skipping greeting messages");
            if (isset($_GET['force'])) {
                echo "ℹ️  No birthdays today - no messages to send\n";
            }
        } else {
            writeLog("Starting birthday GREETING messages at 9:00 AM");
            
            $results = $birthdayService->processAllTodaysBirthdays();
            
            $totalPeople = count($results);
            $successCount = 0;
            $failureCount = 0;
            
            foreach ($results as $result) {
                $person = $result['person'];
                $sendResult = $result['result'];
                
                if ($sendResult['success']) {
                    $successCount++;
                    writeLog("SUCCESS: Birthday GREETING sent to {$person['name']} ({$person['phone']}) - Type: {$person['type']}");
                } else {
                    $failureCount++;
                    writeLog("FAILURE: Failed to send birthday GREETING to {$person['name']} ({$person['phone']}) - Type: {$person['type']} - Error: {$sendResult['error']}");
                }
            }
            
            writeLog("Birthday GREETING completed. Total: $totalPeople, Success: $successCount, Failures: $failureCount");
            $messagesSent = true;
            
            // Output for manual runs
            if (isset($_GET['force'])) {
                echo "🎉 Birthday GREETING Messages Summary:\n";
                echo "====================================\n";
                echo "Time: 9:00 AM - Birthday Greetings\n";
                echo "Total messages: $totalPeople\n";
                echo "Success: $successCount\n";
                echo "Failed: $failureCount\n\n";
                
                if ($totalPeople > 0) {
                    echo "Details:\n";
                    foreach ($results as $result) {
                        $person = $result['person'];
                        $sendResult = $result['result'];
                        $status = $sendResult['success'] ? '✅ SUCCESS' : '❌ FAILED';
                        echo "- {$person['name']} ({$person['phone']}) [{$person['type']}]: $status\n";
                    }
                }
            }
        }
    }
    
    // Check for birthday offer time (9:01 AM) - only if there are birthdays today
    if (shouldRunBirthdayOffer()) {
        if (!hasTodaysBirthdays()) {
            writeLog("No birthdays today - skipping offer messages");
            if (isset($_GET['force'])) {
                echo "ℹ️  No birthdays today - no offer messages to send\n";
            }
        } else {
            writeLog("Starting birthday OFFER messages at 9:01 AM");
            
            $results = $birthdayService->processAllTodaysBirthdayOffers();
        
        $totalPeople = count($results);
        $successCount = 0;
        $failureCount = 0;
        
        foreach ($results as $result) {
            $person = $result['person'];
            $sendResult = $result['result'];
            
            if ($sendResult['success']) {
                $successCount++;
                writeLog("SUCCESS: Birthday OFFER sent to {$person['name']} ({$person['phone']}) - Type: {$person['type']}");
            } else {
                $failureCount++;
                writeLog("FAILURE: Failed to send birthday OFFER to {$person['name']} ({$person['phone']}) - Type: {$person['type']} - Error: {$sendResult['error']}");
            }
        }
        
        writeLog("Birthday OFFER completed. Total: $totalPeople, Success: $successCount, Failures: $failureCount");
        $messagesSent = true;
        
        // Output for manual runs
        if (isset($_GET['force'])) {
            echo "🎁 Birthday OFFER Messages Summary:\n";
            echo "===================================\n";
            echo "Time: 9:01 AM - Birthday Offers\n";
            echo "Total messages: $totalPeople\n";
            echo "Success: $successCount\n";
            echo "Failed: $failureCount\n\n";
            
            if ($totalPeople > 0) {
                echo "Details:\n";
                foreach ($results as $result) {
                    $person = $result['person'];
                    $sendResult = $result['result'];
                    $status = $sendResult['success'] ? '✅ SUCCESS' : '❌ FAILED';
                    echo "- {$person['name']} ({$person['phone']}) [{$person['type']}]: $status\n";
                }
            }
        }
    }
    
    // If running manually with 'both' parameter
    if (isset($_GET['force']) && $_GET['force'] === 'both') {
        writeLog("Manual execution: Running BOTH greeting and offer messages");
        
        echo "🎉🎁 Running BOTH Birthday Messages:\n";
        echo "====================================\n\n";
        
        // Send greetings first
        echo "Step 1: Sending Birthday Greetings...\n";
        $greetingResults = $birthdayService->processAllTodaysBirthdays();
        
        echo "Greeting messages sent: " . count($greetingResults) . "\n";
        echo "Waiting 10 seconds before sending offers...\n\n";
        sleep(10);
        
        // Send offers
        echo "Step 2: Sending Birthday Offers...\n";
        $offerResults = $birthdayService->processAllTodaysBirthdayOffers();
        
        echo "Offer messages sent: " . count($offerResults) . "\n\n";
        echo "✅ Both message types sent successfully!\n";
        
        $messagesSent = true;
    }
    
    if (!$messagesSent) {
        $currentTime = date('H:i');
        writeLog("Not the right time for any birthday messages. Current time: $currentTime");
        
        if (!isset($_GET['force'])) {
            exit("Not the right time for birthday messages.\nGreeting: " . sprintf('%02d:%02d', BIRTHDAY_CHECK_HOUR, BIRTHDAY_CHECK_MINUTE) . "\nOffer: " . sprintf('%02d:%02d', BIRTHDAY_OFFER_CHECK_HOUR, BIRTHDAY_OFFER_CHECK_MINUTE) . "\n");
        }
    }
    
} catch (Exception $e) {
    $errorMessage = "Dual Message Scheduler error: " . $e->getMessage();
    writeLog($errorMessage);
    error_log($errorMessage);
    
    if (isset($_GET['force']) || php_sapi_name() === 'cli') {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}

writeLog("Dual Message Birthday Scheduler finished");
?>
