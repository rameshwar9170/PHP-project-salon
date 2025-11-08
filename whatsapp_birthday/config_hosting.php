<?php
// WhatsApp Birthday & Customer Reminder System - HOSTING Configuration
// Upload करताना हा file config.php ला replace करा

// WhatsApp API Configuration
define('WHATSAPP_API_BASE_URL', 'https://webhook.whatapi.in/webhook/68e0ec7e1b9845c02d33595f');
define('WHATSAPP_OFFER_API_BASE_URL', 'https://webhook.whatapi.in/webhook/68e0e7831b9845c02d33532f');
define('DEFAULT_NUMBER', '917020181674');

// HOSTING Database Configuration - UPDATE THESE VALUES
define('DB_HOST', 'localhost');                    // Your hosting DB host
define('DB_USER', 'your_hosting_db_username');     // Your hosting DB username  
define('DB_PASS', 'your_hosting_db_password');     // Your hosting DB password
define('DB_NAME', 'your_hosting_db_name');         // Your hosting DB name

// Message Templates
define('BIRTHDAY_MESSAGE', 'birthdaygreeting');
define('BIRTHDAY_OFFER_MESSAGE', 'birthdayoffergreeting');
define('CUSTOMER_REMINDER_MESSAGE', 'customerreminder');

// Timezone Configuration - IMPORTANT for hosting
date_default_timezone_set('Asia/Kolkata');

// Scheduling Configuration
define('BIRTHDAY_CHECK_HOUR', 9);              // 9 AM - Birthday messages
define('BIRTHDAY_CHECK_MINUTE', 0);
define('BIRTHDAY_OFFER_CHECK_HOUR', 9);        // 9 AM - Birthday offers
define('BIRTHDAY_OFFER_CHECK_MINUTE', 0);
define('CUSTOMER_REMINDER_CHECK_HOUR', 10);    // 10 AM - Customer reminders
define('CUSTOMER_REMINDER_CHECK_MINUTE', 0);

// Create database connection
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch(PDOException $e) {
        // Log error for hosting environment
        error_log("Database connection failed: " . $e->getMessage());
        
        // Create logs directory if it doesn't exist
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        // Write to custom log file
        file_put_contents($logDir . '/db_error.log', 
            "[" . date('Y-m-d H:i:s') . "] Database connection failed: " . $e->getMessage() . "\n", 
            FILE_APPEND | LOCK_EX
        );
        
        return null;
    }
}

// Initialize database tables for hosting
function initializeDatabase() {
    try {
        $pdo = getDBConnection();
        if (!$pdo) return false;
        
        // Create birthday_logs table
        $sql = "CREATE TABLE IF NOT EXISTS birthday_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT,
            sent_date DATE,
            status VARCHAR(50),
            message TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_employee_date (employee_id, sent_date),
            UNIQUE KEY unique_employee_date (employee_id, sent_date)
        )";
        $pdo->exec($sql);
        
        // Create customer_reminder_logs table
        $sql = "CREATE TABLE IF NOT EXISTS customer_reminder_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            customer_id INT,
            sent_date DATE,
            status VARCHAR(50),
            message TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_customer_date (customer_id, sent_date),
            UNIQUE KEY unique_customer_date (customer_id, sent_date)
        )";
        $pdo->exec($sql);
        
        // Log successful initialization
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        file_put_contents($logDir . '/init.log', 
            "[" . date('Y-m-d H:i:s') . "] Database tables initialized successfully\n", 
            FILE_APPEND | LOCK_EX
        );
        
        return true;
        
    } catch(PDOException $e) {
        error_log("Database initialization failed: " . $e->getMessage());
        
        // Log initialization error
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        file_put_contents($logDir . '/init_error.log', 
            "[" . date('Y-m-d H:i:s') . "] Database initialization failed: " . $e->getMessage() . "\n", 
            FILE_APPEND | LOCK_EX
        );
        
        return false;
    }
}

// Initialize database on first load
initializeDatabase();

// Hosting-specific logging function
function writeHostingLog($message, $logFile = 'system.log') {
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logDir . '/' . $logFile, 
        "[$timestamp] $message\n", 
        FILE_APPEND | LOCK_EX
    );
}

// Test function for hosting environment
function testHostingEnvironment() {
    $results = [];
    
    // Test database connection
    $pdo = getDBConnection();
    $results['database'] = $pdo ? 'Connected' : 'Failed';
    
    // Test logs directory
    $logDir = __DIR__ . '/logs';
    $results['logs_writable'] = is_writable($logDir) ? 'Yes' : 'No';
    
    // Test timezone
    $results['timezone'] = date_default_timezone_get();
    $results['current_time'] = date('Y-m-d H:i:s');
    
    // Test PHP version
    $results['php_version'] = PHP_VERSION;
    
    // Test cURL (for WhatsApp API)
    $results['curl_available'] = function_exists('curl_init') ? 'Yes' : 'No';
    
    return $results;
}

?>

<!-- 
HOSTING SETUP INSTRUCTIONS:

1. Upload करण्यापूर्वी:
   - DB_HOST, DB_USER, DB_PASS, DB_NAME values update करा
   - हा file config.php नावाने save करा

2. Upload केल्यावर:
   - Browser मध्ये test_customer_reminders.php चालवा
   - cPanel मध्ये cron jobs setup करा

3. Cron Jobs:
   0 9 * * * /usr/local/bin/php /home/username/public_html/whatsapp_birthday/comprehensive_scheduler.php
   0 10 * * * /usr/local/bin/php /home/username/public_html/whatsapp_birthday/customer_reminder_scheduler.php

4. Test:
   https://yourdomain.com/whatsapp_birthday/comprehensive_scheduler.php?force=true
-->
