<?php
require_once 'config.php';

class ComprehensiveBirthdayService {
    
    /**
     * Send WhatsApp birthday greeting message
     */
    public function sendBirthdayMessage($phoneNumber, $personName) {
        return $this->sendMessage($phoneNumber, $personName, 'birthday');
    }
    
    /**
     * Send WhatsApp birthday offer message
     */
    public function sendBirthdayOfferMessage($phoneNumber, $personName) {
        return $this->sendMessage($phoneNumber, $personName, 'offer');
    }
    
    /**
     * Send WhatsApp message using the API
     */
    public function sendMessage($phoneNumber, $personName, $messageType = 'birthday') {
        try {
            if ($messageType === 'offer') {
                // Birthday offer message
                $message = BIRTHDAY_OFFER_MESSAGE . "," . $personName;
                $url = WHATSAPP_OFFER_API_BASE_URL . "?number=" . urlencode($phoneNumber) . "&message=" . urlencode($message);
            } else {
                // Regular birthday greeting
                $message = BIRTHDAY_MESSAGE . "," . $personName;
                $url = WHATSAPP_API_BASE_URL . "?number=" . urlencode($phoneNumber) . "&message=" . urlencode($message);
            }
            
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
                'message' => ucfirst($messageType) . ' message sent successfully',
                'api_url' => $url,
                'message_type' => $messageType
            ];
            
        } catch (Exception $e) {
            error_log("WhatsApp API Error: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to send ' . $messageType . ' message'
            ];
        }
    }
    
    /**
     * Get today's birthday employees
     */
    public function getTodaysEmployeeBirthdays() {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return [];
            
            $today = date('m-d'); // Format: MM-DD
            
            $stmt = $pdo->prepare("
                SELECT 
                    employee_id as id,
                    employee_name as name, 
                    contact as phone,
                    'employee' as type,
                    designation,
                    date_of_birth as birthday
                FROM employee_master 
                WHERE DATE_FORMAT(date_of_birth, '%m-%d') = ? 
                AND contact IS NOT NULL 
                AND contact != ''
            ");
            $stmt->execute([$today]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getTodaysEmployeeBirthdays: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get tomorrow's birthday employees (for offer messages)
     */
    public function getTomorrowsEmployeeBirthdays() {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return [];
            
            $tomorrow = date('m-d', strtotime('+1 day')); // Format: MM-DD
            
            $stmt = $pdo->prepare("
                SELECT 
                    employee_id as id,
                    employee_name as name, 
                    contact as phone,
                    'employee' as type,
                    designation,
                    date_of_birth as birthday
                FROM employee_master 
                WHERE DATE_FORMAT(date_of_birth, '%m-%d') = ? 
                AND contact IS NOT NULL 
                AND contact != ''
            ");
            $stmt->execute([$tomorrow]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getTomorrowsEmployeeBirthdays: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get today's birthday customers
     */
    public function getTodaysCustomerBirthdays() {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return [];
            
            $today = date('m-d'); // Format: MM-DD
            
            $stmt = $pdo->prepare("
                SELECT 
                    id,
                    full_name as name, 
                    mobile_number as phone,
                    'customer' as type,
                    gender,
                    date_of_birth as birthday
                FROM customer_master 
                WHERE DATE_FORMAT(date_of_birth, '%m-%d') = ? 
                AND mobile_number IS NOT NULL 
                AND mobile_number != ''
                AND status = '0'
            ");
            $stmt->execute([$today]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getTodaysCustomerBirthdays: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get tomorrow's birthday customers (for offer messages)
     */
    public function getTomorrowsCustomerBirthdays() {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return [];
            
            $tomorrow = date('m-d', strtotime('+1 day')); // Format: MM-DD
            
            $stmt = $pdo->prepare("
                SELECT 
                    id,
                    full_name as name, 
                    mobile_number as phone,
                    'customer' as type,
                    gender,
                    date_of_birth as birthday
                FROM customer_master 
                WHERE DATE_FORMAT(date_of_birth, '%m-%d') = ? 
                AND mobile_number IS NOT NULL 
                AND mobile_number != ''
                AND status = '0'
            ");
            $stmt->execute([$tomorrow]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getTomorrowsCustomerBirthdays: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get today's birthday people from appointment_master (unique contacts)
     */
    public function getTodaysAppointmentBirthdays() {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return [];
            
            $today = date('m-d'); // Format: MM-DD
            
            // Get unique customers from appointment_master who have birthdays today
            $stmt = $pdo->prepare("
                SELECT DISTINCT
                    cm.id,
                    cm.full_name as name, 
                    cm.mobile_number as phone,
                    'appointment_customer' as type,
                    cm.date_of_birth as birthday
                FROM appointment_master am
                JOIN customer_master cm ON am.id = cm.id
                WHERE DATE_FORMAT(cm.date_of_birth, '%m-%d') = ? 
                AND cm.mobile_number IS NOT NULL 
                AND cm.mobile_number != ''
                AND cm.status = '0'
            ");
            $stmt->execute([$today]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getTodaysAppointmentBirthdays: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get tomorrow's birthday people from appointment_master (for offer messages)
     */
    public function getTomorrowsAppointmentBirthdays() {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return [];
            
            $tomorrow = date('m-d', strtotime('+1 day')); // Format: MM-DD
            
            // Get unique customers from appointment_master who have birthdays tomorrow
            $stmt = $pdo->prepare("
                SELECT DISTINCT
                    cm.id,
                    cm.full_name as name, 
                    cm.mobile_number as phone,
                    'appointment_customer' as type,
                    cm.date_of_birth as birthday
                FROM appointment_master am
                JOIN customer_master cm ON am.id = cm.id
                WHERE DATE_FORMAT(cm.date_of_birth, '%m-%d') = ? 
                AND cm.mobile_number IS NOT NULL 
                AND cm.mobile_number != ''
                AND cm.status = '0'
            ");
            $stmt->execute([$tomorrow]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getTomorrowsAppointmentBirthdays: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get ALL today's birthdays from all sources
     */
    public function getAllTodaysBirthdays() {
        $employees = $this->getTodaysEmployeeBirthdays();
        $customers = $this->getTodaysCustomerBirthdays();
        $appointmentCustomers = $this->getTodaysAppointmentBirthdays();
        
        // Merge all arrays
        $allBirthdays = array_merge($employees, $customers, $appointmentCustomers);
        
        // Remove duplicates based on phone number
        $uniqueBirthdays = [];
        $seenPhones = [];
        
        foreach ($allBirthdays as $person) {
            $phone = $person['phone'];
            if (!in_array($phone, $seenPhones)) {
                $uniqueBirthdays[] = $person;
                $seenPhones[] = $phone;
            }
        }
        
        return $uniqueBirthdays;
    }
    
    /**
     * Get ALL tomorrow's birthdays from all sources (for offer messages)
     */
    public function getAllTomorrowsBirthdays() {
        $employees = $this->getTomorrowsEmployeeBirthdays();
        $customers = $this->getTomorrowsCustomerBirthdays();
        $appointmentCustomers = $this->getTomorrowsAppointmentBirthdays();
        
        // Merge all arrays
        $allBirthdays = array_merge($employees, $customers, $appointmentCustomers);
        
        // Remove duplicates based on phone number
        $uniqueBirthdays = [];
        $seenPhones = [];
        
        foreach ($allBirthdays as $person) {
            $phone = $person['phone'];
            if (!in_array($phone, $seenPhones)) {
                $uniqueBirthdays[] = $person;
                $seenPhones[] = $phone;
            }
        }
        
        return $uniqueBirthdays;
    }
    
    /**
     * Log birthday message sent
     */
    public function logBirthdayMessage($personId, $personType, $status, $message = '') {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return false;
            
            // Create comprehensive birthday logs table if it doesn't exist
            $sql = "CREATE TABLE IF NOT EXISTS comprehensive_birthday_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                person_id INT,
                person_type VARCHAR(50),
                sent_date DATE,
                status VARCHAR(50),
                message TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_person_date (person_id, person_type, sent_date)
            )";
            $pdo->exec($sql);
            
            $stmt = $pdo->prepare("
                INSERT INTO comprehensive_birthday_logs (person_id, person_type, sent_date, status, message) 
                VALUES (?, ?, CURDATE(), ?, ?)
                ON DUPLICATE KEY UPDATE status = ?, message = ?
            ");
            $stmt->execute([$personId, $personType, $status, $message, $status, $message]);
            
            return true;
            
        } catch (PDOException $e) {
            error_log("Database error in logBirthdayMessage: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Process all today's birthdays from all sources (greeting messages)
     */
    public function processAllTodaysBirthdays() {
        $allPeople = $this->getAllTodaysBirthdays();
        $results = [];
        
        foreach ($allPeople as $person) {
            $result = $this->sendBirthdayMessage($person['phone'], $person['name']);
            
            // Log the result
            $status = $result['success'] ? 'sent' : 'failed';
            $message = $result['success'] ? $result['message'] : $result['error'];
            $this->logBirthdayMessage($person['id'], $person['type'], $status, $message . ' (greeting)');
            
            $results[] = [
                'person' => $person,
                'result' => $result
            ];
            
            // Add small delay between messages to avoid rate limiting
            sleep(1);
        }
        
        return $results;
    }
    
    /**
     * Process all tomorrow's birthday offers (offer messages sent 1 day before)
     */
    public function processAllTomorrowsBirthdayOffers() {
        $allPeople = $this->getAllTomorrowsBirthdays();
        $results = [];
        
        foreach ($allPeople as $person) {
            $result = $this->sendBirthdayOfferMessage($person['phone'], $person['name']);
            
            // Log the result
            $status = $result['success'] ? 'sent' : 'failed';
            $message = $result['success'] ? $result['message'] : $result['error'];
            $this->logBirthdayMessage($person['id'], $person['type'], $status, $message . ' (offer - 1 day before)');
            
            $results[] = [
                'person' => $person,
                'result' => $result
            ];
            
            // Add small delay between messages to avoid rate limiting
            sleep(1);
        }
        
        return $results;
    }
    
    /**
     * Get statistics for all birthday sources
     */
    public function getBirthdayStatistics() {
        $employees = $this->getTodaysEmployeeBirthdays();
        $customers = $this->getTodaysCustomerBirthdays();
        $appointmentCustomers = $this->getTodaysAppointmentBirthdays();
        $allUnique = $this->getAllTodaysBirthdays();
        
        return [
            'employees' => count($employees),
            'customers' => count($customers),
            'appointment_customers' => count($appointmentCustomers),
            'total_unique' => count($allUnique),
            'details' => [
                'employees' => $employees,
                'customers' => $customers,
                'appointment_customers' => $appointmentCustomers,
                'all_unique' => $allUnique
            ]
        ];
    }
}
?>
