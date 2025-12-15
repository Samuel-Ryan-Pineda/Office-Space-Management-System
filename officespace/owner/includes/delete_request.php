<?php
// Include the database connection
include('../includes/database.php');

// Get the raw input and decode the JSON
$request_body = file_get_contents('php://input');
$data = json_decode($request_body, true);

// Check if the request ID is set
if (isset($data['id'])) {
    $request_id = intval($data['id']);

    // Prepare and execute the delete query
    $query = "DELETE FROM Request WHERE Request_ID = ?";
    $stmt = $db_connection->prepare($query);
    $stmt->bind_param('i', $request_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Request successfully deleted.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete the request.']);
    }

    $stmt->close();
    $db_connection->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>
