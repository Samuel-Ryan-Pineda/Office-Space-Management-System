<?php
include 'database.php';

$query = "
    SELECT r.Request_ID, r.Tenant_ID, r.Office_Space_ID, r.Request_Date, r.Priority, r.Status, 
           t.FirstName, t.MiddleName, t.LastName
    FROM Request r
    LEFT JOIN Tenant t ON r.Tenant_ID = t.Tenant_ID
    WHERE r.Status = 'Unresolved'
";

$result = mysqli_query($db_connection, $query);
$unresolved_requests = [];

while ($row = mysqli_fetch_assoc($result)) {
    $unresolved_requests[] = [
        'RequestID' => $row['Request_ID'],
        'FullName' => $row['FirstName'] . ' ' . $row['MiddleName'] . ' ' . $row['LastName'],
        'OfficeID' => 'Space No. ' . $row['Office_Space_ID'],
        'RequestDate' => $row['Request_Date'],
        'Priority' => $row['Priority']
    ];
}

// Close the database connection
mysqli_close($db_connection);

// Output the data as JSON
echo json_encode(['unresolved_requests' => $unresolved_requests]);
?>
