<?php
include("../db/db.php");

if (isset($_GET['membership_id'])) {
   
    $membership_id = intval($_GET['membership_id']);
    $query = $conn->prepare("SELECT membership_name, benefit, duration, services FROM membership_master WHERE membership_id = ?");
    $query->bind_param("i", $membership_id);
    $query->execute();
    $result = $query->get_result();

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode($data);
    } else {
        echo json_encode(['error' => 'No membership found']);
    }

   
    $query->close();
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
