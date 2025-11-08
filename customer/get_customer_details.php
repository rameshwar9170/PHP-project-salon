<?php
include("../db/db.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    try {
        $query = "SELECT mobile_number, gender, date_of_birth FROM customer_master WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $customer_details = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode($customer_details);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Failed to fetch customer details: ' . $e->getMessage()]);
    }
}
?>
