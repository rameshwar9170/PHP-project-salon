<?php
require_once 'config.php';

class WhatsAppService {
    
    /**
     * Send WhatsApp message using the API with dynamic number and name
     */
    public function sendMessage($phoneNumber, $employeeName) {
        try {
            // Format: webhook.whatapi.in/webhook/68e0ec7e1b9845c02d33595f?number=919175514916&message=birthdaygreeting,rameshwar chate
            $message = BIRTHDAY_MESSAGE . "," . $employeeName;
            $url = WHATSAPP_API_BASE_URL . "?number=" . urlencode($phoneNumber) . "&message=" . urlencode($message);
            
            // Initialize cURL
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            
            // Execute the request
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                throw new Exception("cURL Error: " . $error);
            }
            
            if ($httpCode !== 200) {
                throw new Exception("HTTP Error: " . $httpCode . " - " . $response);
            }
            
            return [
                'success' => true,
                'response' => $response,
                'message' => 'Message sent successfully',
                'api_url' => $url // For debugging
            ];
            
        } catch (Exception $e) {
            error_log("WhatsApp API Error: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to send message'
            ];
        }
    }
    
    /**
     * Send birthday message to an employee
     */
    public function sendBirthdayMessage($employee) {
        return $this->sendMessage($employee['contact'], $employee['employee_name']);
    }
    
    /**
     * Get today's birthday employees
     */
    public function getTodaysBirthdays() {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return [];
            
            $today = date('m-d'); // Format: MM-DD
            
            $stmt = $pdo->prepare("
                SELECT em.*, bl.sent_date 
                FROM employee_master em 
                LEFT JOIN birthday_logs bl ON em.employee_id = bl.employee_id AND bl.sent_date = CURDATE()
                WHERE DATE_FORMAT(em.date_of_birth, '%m-%d') = ? 
                AND bl.sent_date IS NULL
                AND em.contact IS NOT NULL 
                AND em.contact != ''
            ");
            $stmt->execute([$today]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getTodaysBirthdays: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Log birthday message sent
     */
    public function logBirthdayMessage($employeeId, $status, $message = '') {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return false;
            
            $stmt = $pdo->prepare("
                INSERT INTO birthday_logs (employee_id, sent_date, status, message) 
                VALUES (?, CURDATE(), ?, ?)
                ON DUPLICATE KEY UPDATE status = ?, message = ?
            ");
            $stmt->execute([$employeeId, $status, $message, $status, $message]);
            
            return true;
            
        } catch (PDOException $e) {
            error_log("Database error in logBirthdayMessage: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Process all today's birthdays
     */
    public function processTodaysBirthdays() {
        $employees = $this->getTodaysBirthdays();
        $results = [];
        
        foreach ($employees as $employee) {
            $result = $this->sendBirthdayMessage($employee);
            
            // Log the result
            $status = $result['success'] ? 'sent' : 'failed';
            $message = $result['success'] ? $result['message'] : $result['error'];
            $this->logBirthdayMessage($employee['employee_id'], $status, $message);
            
            $results[] = [
                'employee' => $employee,
                'result' => $result
            ];
            
            // Add small delay between messages to avoid rate limiting
            sleep(1);
        }
        
        return $results;
    }
}
?>
