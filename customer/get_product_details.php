<?php
// Include the database connection
include("../db/db.php");

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']); // Sanitize the input to ensure it's an integer

    try {
        // Prepare the SQL query to fetch product details
        $query = "SELECT MRP, GST, HSN, duration, discount, price FROM product_master WHERE product_id = :product_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        $stmt->execute();

        // Fetch the result
        $product_details = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product_details) {
            // Return the details as JSON
            echo json_encode($product_details);
        } else {
            // If no product found, return an empty JSON response
            echo json_encode([]);
        }
    } catch (PDOException $e) {
        // Handle database errors
        echo json_encode(['error' => 'Failed to fetch product details: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Product ID not provided']);
}
?>
