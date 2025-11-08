<?php
// whatsapp_cron.php - Run this via cron job every hour
include("../db/db.php");
include("whatsapp_functions.php");

$currentTime = date('Y-m-d H:i:s');

// Get pending automation tasks
$query = "SELECT * FROM whatsapp_automation_schedule 
          WHERE status = 'active' 
          AND schedule_time <= ? 
          ORDER BY schedule_time ASC";
$stmt = $conn->prepare($query);
$stmt->execute([$currentTime]);
$automations = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($automations as $automation) {
    $customers = array();
    
    switch($automation['type']) {
        case 'monthly_reminder':
            // Get customers who haven't visited last month
            $custQuery = "SELECT cm.id, cm.full_name as name, cm.mobile_number as mobile 
                         FROM customer_master cm 
                         WHERE cm.status = '0' 
                         AND cm.id NOT IN (
                             SELECT DISTINCT custid FROM invoice 
                             WHERE MONTH(adddate) = MONTH(CURRENT_DATE - INTERVAL 1 MONTH)
                         )";
            break;
            
        case 'weekly_promo':
            // Get all active customers
            $custQuery = "SELECT id, full_name as name, mobile_number as mobile 
                         FROM customer_master WHERE status = '0'";
            break;
    }
    
    if(isset($custQuery)) {
        $result = $conn->query($custQuery);
        $customers = $result->fetchAll(PDO::FETCH_ASSOC);
        
        // Send messages
        $bulkResults = sendBulkWhatsAppMessages($customers, 'loyaltycardpromo');
        
        // Update automation status
        $updateStmt = $conn->prepare("UPDATE whatsapp_automation_schedule 
                                     SET status = 'completed', executed_at = NOW() 
                                     WHERE id = ?");
        $updateStmt->execute([$automation['id']]);
        
        echo "Automation {$automation['id']} executed for " . count($customers) . " customers\n";
    }
}
?>
