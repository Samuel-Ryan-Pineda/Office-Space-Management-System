<?php
include('../includes/database.php');

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id'])) {
    $request_id = intval($data['id']);
    $current_date = date('Y-m-d');

    // Update the request as resolved
    $update_query = "UPDATE Request SET Status = 'Resolved', Resolution_Date = ? WHERE Request_ID = ?";
    $stmt = $db_connection->prepare($update_query);
    $stmt->bind_param('si', $current_date, $request_id);

    if ($stmt->execute()) {
        // Fetch updated data to return
        $fetch_query = "SELECT r.Request_ID, r.Tenant_ID, r.Office_Space_ID, r.Request_Date, r.Priority, r.Type, r.Resolution_Date,
                               CONCAT(t.FirstName, ' ', t.MiddleName, ' ', t.LastName) AS TenantName
                        FROM Request r
                        LEFT JOIN Tenant t ON r.Tenant_ID = t.tenant_id
                        WHERE r.Request_ID = ?";
        $stmt_fetch = $db_connection->prepare($fetch_query);
        $stmt_fetch->bind_param('i', $request_id);
        $stmt_fetch->execute();
        $result = $stmt_fetch->get_result()->fetch_assoc();

        echo json_encode([
            'success' => true,
            'message' => 'Request marked as resolved.',
            'tenant_name' => $result['TenantName'],
            'office_space_id' => $result['Office_Space_ID'],
            'type' => $result['Type'],
            'request_date' => $result['Request_Date'],
            'priority' => $result['Priority'],
            'resolution_date' => $result['Resolution_Date'],
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to resolve the request.']);
    }

    $stmt->close();
    $db_connection->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>
