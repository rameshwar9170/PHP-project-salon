<?php
// WhatsApp Birthday System Configuration

// WhatsApp API Configuration
define('WHATSAPP_API_BASE_URL', 'https://webhook.whatapi.in/webhook/68e0ec7e1b9845c02d33595f');
define('WHATSAPP_OFFER_API_BASE_URL', 'https://webhook.whatapi.in/webhook/68e0e7831b9845c02d33532f');
define('DEFAULT_NUMBER', '917020181674');

// Database Configuration - Using local XAMPP database on port 3307
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'c3salon');

// Birthday Message Templates
define('BIRTHDAY_MESSAGE', 'birthdaygreeting');
define('BIRTHDAY_OFFER_MESSAGE', 'birthdayoffergreeting');

// Timezone Configuration
date_default_timezone_set('Asia/Kolkata');

// Birthday Greeting Check Time (on birthday day)
define('BIRTHDAY_CHECK_HOUR', 9);   // 9 AM in 24-hour format
define('BIRTHDAY_CHECK_MINUTE', 0);  // 0 minutes

// Birthday Offer Check Time (1 day before birthday)
define('BIRTHDAY_OFFER_CHECK_HOUR', 9);   // 9 AM in 24-hour format
define('BIRTHDAY_OFFER_CHECK_MINUTE', 0);  // 0 minutes (same time, different day)

// Create database connection
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";port=3306;dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return null;
    }
}

// Initialize birthday_logs table for existing database
function initializeDatabase() {
    try {
        // Connect to the existing database
        $pdo = getDBConnection();
        if (!$pdo) return false;
        
        // Create birthday_logs table to track sent messages (using employee_id instead of contact_id)
        $sql = "CREATE TABLE IF NOT EXISTS birthday_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT,
            sent_date DATE,
            status VARCHAR(50),
            message TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (employee_id) REFERENCES employee_master(employee_id) ON DELETE CASCADE,
            UNIQUE KEY unique_employee_date (employee_id, sent_date)
        )";
        $pdo->exec($sql);
        
        return true;
    } catch(PDOException $e) {
        error_log("Database initialization failed: " . $e->getMessage());
        return false;
    }
}

// Initialize database on first load
initializeDatabase();
?>
