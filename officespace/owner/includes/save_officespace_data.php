<?php
require 'database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get POST values
    $officeSpaceID = $_POST['officeSpaceID'];
    $floorNumber = $_POST['floorNumber'];
    $size = $_POST['size'];
    $monthlyRate = $_POST['monthlyRate'];
    $availability = $_POST['availability'];

    // Prepare the SQL statement
    $stmt = $db_connection->prepare("INSERT INTO office_space (office_space_id, floor_number, size, monthly_rate, availability_status) VALUES (?, ?, ?, ?, ?)");

    // Bind the parameters
    $stmt->bind_param("issds", $officeSpaceID, $floorNumber, $size, $monthlyRate, $availability);

    // Execute the statement
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Office space added successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error adding office space: ' . $stmt->error]);
    }

    // Close the statement
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

// Close the database connection
$db_connection->close();
?>

