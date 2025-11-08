<?php
require_once 'config.php';

class ContactManager {
    
    /**
     * Add a new contact
     */
    public function addContact($name, $phone, $birthday) {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return false;
            
            // Validate birthday format
            $birthdayDate = DateTime::createFromFormat('Y-m-d', $birthday);
            if (!$birthdayDate) {
                throw new Exception("Invalid birthday format. Use YYYY-MM-DD");
            }
            
            $stmt = $pdo->prepare("INSERT INTO contacts (name, phone, birthday) VALUES (?, ?, ?)");
            $result = $stmt->execute([$name, $phone, $birthday]);
            
            return $result ? $pdo->lastInsertId() : false;
            
        } catch (PDOException $e) {
            error_log("Database error in addContact: " . $e->getMessage());
            return false;
        } catch (Exception $e) {
            error_log("Error in addContact: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update an existing contact
     */
    public function updateContact($id, $name, $phone, $birthday) {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return false;
            
            // Validate birthday format
            $birthdayDate = DateTime::createFromFormat('Y-m-d', $birthday);
            if (!$birthdayDate) {
                throw new Exception("Invalid birthday format. Use YYYY-MM-DD");
            }
            
            $stmt = $pdo->prepare("UPDATE contacts SET name = ?, phone = ?, birthday = ? WHERE id = ?");
            return $stmt->execute([$name, $phone, $birthday, $id]);
            
        } catch (PDOException $e) {
            error_log("Database error in updateContact: " . $e->getMessage());
            return false;
        } catch (Exception $e) {
            error_log("Error in updateContact: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete a contact
     */
    public function deleteContact($id) {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return false;
            
            $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
            return $stmt->execute([$id]);
            
        } catch (PDOException $e) {
            error_log("Database error in deleteContact: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all contacts
     */
    public function getAllContacts() {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return [];
            
            $stmt = $pdo->query("SELECT * FROM contacts ORDER BY name ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getAllContacts: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get a specific contact by ID
     */
    public function getContact($id) {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return null;
            
            $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getContact: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get upcoming birthdays (next 30 days)
     */
    public function getUpcomingBirthdays($days = 30) {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return [];
            
            $stmt = $pdo->prepare("
                SELECT *, 
                       DATE_FORMAT(birthday, '%m-%d') as birthday_md,
                       CASE 
                           WHEN DATE_FORMAT(birthday, '%m-%d') >= DATE_FORMAT(CURDATE(), '%m-%d')
                           THEN DATEDIFF(
                               STR_TO_DATE(CONCAT(YEAR(CURDATE()), '-', DATE_FORMAT(birthday, '%m-%d')), '%Y-%m-%d'),
                               CURDATE()
                           )
                           ELSE DATEDIFF(
                               STR_TO_DATE(CONCAT(YEAR(CURDATE()) + 1, '-', DATE_FORMAT(birthday, '%m-%d')), '%Y-%m-%d'),
                               CURDATE()
                           )
                       END as days_until_birthday
                FROM contacts 
                HAVING days_until_birthday <= ?
                ORDER BY days_until_birthday ASC, name ASC
            ");
            $stmt->execute([$days]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getUpcomingBirthdays: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Search contacts by name or phone
     */
    public function searchContacts($query) {
        try {
            $pdo = getDBConnection();
            if (!$pdo) return [];
            
            $searchTerm = '%' . $query . '%';
            $stmt = $pdo->prepare("
                SELECT * FROM contacts 
                WHERE name LIKE ? OR phone LIKE ? 
                ORDER BY name ASC
            ");
            $stmt->execute([$searchTerm, $searchTerm]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in searchContacts: " . $e->getMessage());
            return [];
        }
    }
}
?>
