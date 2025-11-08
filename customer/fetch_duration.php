<?php
include("../db/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name_id'])) {
    $name_id = filter_var($_POST['name_id'], FILTER_SANITIZE_NUMBER_INT);

    try {
        $stmt = $conn->prepare("SELECT duration, benefit, price FROM membership_master WHERE name_id = :name_id");
        $stmt->bindParam(':name_id', $name_id, PDO::PARAM_INT);
        $stmt->execute();
        $durations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($durations);
    } catch (Exception $e) {
        echo json_encode(['error' => 'Error fetching durations: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
