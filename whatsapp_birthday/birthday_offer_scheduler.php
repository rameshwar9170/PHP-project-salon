<?php
require_once 'ComprehensiveBirthdayService.php';

/**
 * Birthday Offer Scheduler
 * Sends offer messages 1 day BEFORE birthday at 9:00 AM
 */

// Log file for scheduler activities
$logFile = __DIR__ . '/logs/birthday_offer_scheduler.log';

// Ensure logs directory exists
if (!is_dir(__DIR__ . '/logs')) {
    mkdir(__DIR__ . '/logs', 0755, true);
}

function writeLog($message) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND | LOCK_EX);
}

function shouldRunOfferMessages() {
    $currentHour = (int)date('H');
    $currentMinute = (int)date('i');
    
    // Check if current time is 9:00 AM (for offer messages)
    if ($currentHour == BIRTHDAY_OFFER_CHECK_HOUR && 
        $currentMinute >= BIRTHDAY_OFFER_CHECK_MINUTE && 
        $currentMinute <= (BIRTHDAY_OFFER_CHECK_MINUTE + 1)) {
        return true;
    }
    
    // Allow manual execution anytime
    if (isset($_GET['force']) && $_GET['force'] === 'offer') {
        return true;
    }
    
    return false;
}

function hasTomorrowsBirthdays() {
    $birthdayService = new ComprehensiveBirthdayService();
    $tomorrowsPeople = $birthdayService->getAllTomorrowsBirthdays();
    return count($tomorrowsPeople) > 0;
}

// Main execution
try {
    writeLog("Birthday Offer Scheduler started");
    
    $birthdayService = new ComprehensiveBirthdayService();
    
    // Check for offer message time (9:00 AM for tomorrow's birthdays)
    if (shouldRunOfferMessages()) {
        if (!hasTomorrowsBirthdays()) {
            writeLog("No birthdays tomorrow - skipping offer messages");
            if (isset($_GET['force'])) {
                echo "ℹ️  उद्या कोणाचाही birthday नाही - offer messages पाठवण्याची गरज नाही\n";
            }
        } else {
            writeLog("Starting birthday OFFER messages for tomorrow's birthdays");
            
            $results = $birthdayService->processAllTomorrowsBirthdayOffers();
            
            $totalPeople = count($results);
            $successCount = 0;
            $failureCount = 0;
            
            foreach ($results as $result) {
                $person = $result['person'];
                $sendResult = $result['result'];
                
                if ($sendResult['success']) {
                    $successCount++;
                    writeLog("SUCCESS: Birthday OFFER sent to {$person['name']} ({$person['phone']}) - Type: {$person['type']} - Birthday tomorrow");
                } else {
                    $failureCount++;
                    writeLog("FAILURE: Failed to send birthday OFFER to {$person['name']} ({$person['phone']}) - Type: {$person['type']} - Error: {$sendResult['error']}");
                }
            }
            
            writeLog("Birthday OFFER completed. Total: $totalPeople, Success: $successCount, Failures: $failureCount");
            
            // Output for manual runs
            if (isset($_GET['force'])) {
                echo "🎁 Birthday OFFER Messages Summary:\n";
                echo "===================================\n";
                echo "Time: 9:00 AM - Birthday Offers (1 day before birthday)\n";
                echo "Tomorrow's birthdays: " . date('d M Y', strtotime('+1 day')) . "\n";
                echo "Total messages: $totalPeople\n";
                echo "Success: $successCount\n";
                echo "Failed: $failureCount\n\n";
                
                if ($totalPeople > 0) {
                    echo "Details:\n";
                    foreach ($results as $result) {
                        $person = $result['person'];
                        $sendResult = $result['result'];
                        $status = $sendResult['success'] ? '✅ SUCCESS' : '❌ FAILED';
                        echo "- {$person['name']} ({$person['phone']}) [{$person['type']}]: $status (Birthday: tomorrow)\n";
                    }
                } else {
                    echo "ℹ️  No offer messages sent\n";
                }
            }
        }
    } else {
        $currentTime = date('H:i');
        writeLog("Not the right time for offer messages. Current time: $currentTime");
        
        if (isset($_GET['force'])) {
            echo "⏰ सध्या offer messages चा वेळ नाही.\n";
            echo "Offer messages वेळ: " . sprintf('%02d:%02d', BIRTHDAY_OFFER_CHECK_HOUR, BIRTHDAY_OFFER_CHECK_MINUTE) . " (उद्याच्या birthdays साठी)\n";
            echo "सध्याचा वेळ: $currentTime\n";
        }
    }
    
} catch (Exception $e) {
    $errorMessage = "Birthday Offer Scheduler error: " . $e->getMessage();
    writeLog($errorMessage);
    error_log($errorMessage);
    
    if (isset($_GET['force']) || php_sapi_name() === 'cli') {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}

writeLog("Birthday Offer Scheduler finished");
?>
