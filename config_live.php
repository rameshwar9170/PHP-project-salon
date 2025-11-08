<?php
/**
 * Live Server Configuration
 * 
 * IMPORTANT: Edit this file with your live server settings
 * This will fix invoice link issues on live server
 */

// ========================================
// LIVE SERVER URL CONFIGURATION
// ========================================

// Option 1: If ITPL folder is in the root of your domain
// Example: https://yourdomain.com/public_invoice.php
// define('WF_PUBLIC_BASE_URL', 'https://yourdomain.com');

// Option 2: If ITPL folder is in a subfolder
// Example: https://yourdomain.com/ITPL/public_invoice.php
// define('WF_PUBLIC_BASE_URL', 'https://yourdomain.com/ITPL');

// Option 3: Auto-detect (current setting - may not work on all servers)
// Leave commented to use auto-detection

// UNCOMMENT AND EDIT ONE OF THE LINES ABOVE!
// Example:
// define('WF_PUBLIC_BASE_URL', 'https://c3salon.com');

// ========================================
// DATABASE CONFIGURATION (if different from db/db.php)
// ========================================

// Uncomment and edit if your live database settings are different
// define('LIVE_DB_HOST', 'localhost');
// define('LIVE_DB_NAME', 'your_database_name');
// define('LIVE_DB_USER', 'your_database_user');
// define('LIVE_DB_PASS', 'your_database_password');

// ========================================
// DEBUG MODE
// ========================================

// Set to true to enable error display (ONLY for debugging!)
// Set to false in production
define('DEBUG_MODE', false);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ========================================
// ENVIRONMENT DETECTION
// ========================================

// Automatically detect if running on localhost or live server
function isLocalhost() {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return ($host === 'localhost' || 
            $host === '127.0.0.1' || 
            $host === '::1' || 
            strpos($host, '192.168.') === 0 ||
            strpos($host, '10.0.') === 0);
}

// ========================================
// LOGGING
// ========================================

// Enable logging for debugging
define('ENABLE_LOGGING', true);

function log_error($message) {
    if (ENABLE_LOGGING) {
        $logFile = __DIR__ . '/logs/system_errors.log';
        $logDir = dirname($logFile);
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $timestamp = date('Y-m-d H:i:s');
        @file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
    }
}

// ========================================
// INSTRUCTIONS
// ========================================

/*

HOW TO USE THIS FILE:

1. FIND YOUR LIVE SERVER URL
   - If your site is at: https://example.com/
     AND files are in root: use https://example.com
     AND files are in ITPL folder: use https://example.com/ITPL

2. UNCOMMENT AND EDIT THE LINE
   Find this line above:
   // define('WF_PUBLIC_BASE_URL', 'https://yourdomain.com/ITPL');
   
   Remove the // and change to your domain:
   define('WF_PUBLIC_BASE_URL', 'https://yourrealdomain.com/ITPL');

3. SAVE AND UPLOAD
   Upload this file to your live server

4. TEST
   Visit: https://yourdomain.com/ITPL/debug_invoice_link.php
   Check if links work

EXAMPLES:

Example 1: Domain root installation
- Your site: https://c3salon.com/
- Files at: /public_html/public_invoice.php
- Use: define('WF_PUBLIC_BASE_URL', 'https://c3salon.com');

Example 2: Subfolder installation
- Your site: https://mysite.com/salon/
- Files at: /public_html/salon/public_invoice.php
- Use: define('WF_PUBLIC_BASE_URL', 'https://mysite.com/salon');

Example 3: Subdomain
- Your site: https://salon.mysite.com/
- Files at: /public_html/public_invoice.php
- Use: define('WF_PUBLIC_BASE_URL', 'https://salon.mysite.com');

*/

?>
