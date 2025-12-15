<?php
// Include the database connection
include('../includes/database.php');

// Get the Request ID from the query string
$request_id = $_GET['id'];

// Fetch the details for the specific request
$query = "SELECT r.Request_ID, r.Tenant_ID, r.Office_Space_ID, r.Description, r.Type, r.Priority, r.Status, 
                 r.Request_Date, r.Resolution_Date,
                 CONCAT(t.FirstName, ' ', t.MiddleName, ' ', t.LastName) AS TenantName
          FROM Request r
          LEFT JOIN Tenant t ON r.Tenant_ID = t.tenant_id
          WHERE r.Request_ID = ?";
$stmt = $db_connection->prepare($query);
$stmt->bind_param("i", $request_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Fetch the data and return it as JSON
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    // Return an error if no request was found
    echo json_encode(['error' => 'Request not found']);
}

$stmt->close();
?>
