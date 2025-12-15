<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include your database connection
include('database.php');

// Get the data from the request
$data = json_decode(file_get_contents('php://input'), true);

// Log incoming data to debug
file_put_contents('debug.log', 'Incoming data: ' . print_r($data, true) . "\n", FILE_APPEND);

if (isset($data['id'])) {
    $officeSpaceId = $data['id'];

    // Prepare and execute the delete query
    $query = "DELETE FROM office_space WHERE office_space_id = ?";
    if ($stmt = $db_connection->prepare($query)) {
        $stmt->bind_param("s", $officeSpaceId);
        if ($stmt->execute()) {
            echo json_encode(["success" => true]);
        } else {
            file_put_contents('debug.log', 'Error executing query: ' . $stmt->error . "\n", FILE_APPEND); // Log error
            echo json_encode(["success" => false, "message" => "Error deleting office space"]);
        }
    } else {
        file_put_contents('debug.log', 'Error preparing query: ' . $db_connection->error . "\n", FILE_APPEND); // Log error
        echo json_encode(["success" => false, "message" => "Query preparation failed"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid ID"]);
}

// Close the connection
$db_connection->close();
?>