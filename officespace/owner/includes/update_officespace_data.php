<?php
require 'database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the form data
    $officeSpaceID = $_POST['updateOfficeSpaceID'];
    $floorNumber = $_POST['updateFloorNumber'];
    $size = $_POST['updateSize'];
    $monthlyRate = $_POST['updateMonthlyRate'];
    $availability = $_POST['updateAvailability']; // 'Available' or 'Occupied'

    // Debugging: Check the value of availability
    error_log("Received availability: " . $availability);  // Logs the value to the error log

    // Prepare the SQL statement for updating the record
    $stmt = $db_connection->prepare("UPDATE office_space SET floor_number = ?, size = ?, monthly_rate = ?, availability_status = ? WHERE office_space_id = ?");

    if ($stmt === false) {
        error_log("Failed to prepare statement: " . $db_connection->error);
        echo json_encode(['status' => 'error', 'message' => 'Failed to prepare statement']);
        exit;
    }

    // Bind the parameters
    $stmt->bind_param("ssdsi", $floorNumber, $size, $monthlyRate, $availability, $officeSpaceID);

    // Execute the statement
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Office space updated successfully']);
    } else {
        error_log("Error executing statement: " . $stmt->error);
        echo json_encode(['status' => 'error', 'message' => 'Error updating office space: ' . $stmt->error]);
    }

    // Close the statement
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

// Close the database connection
$db_connection->close();
?>