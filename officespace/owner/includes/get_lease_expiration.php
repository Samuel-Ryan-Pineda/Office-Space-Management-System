<?php
include 'database.php';

$query = "
    SELECT u.FirstName, u.MiddleName, u.LastName, o.Office_Space_ID, l.End_Date,
           CASE
               WHEN l.End_Date > CURDATE() AND l.End_Date <= CURDATE() + INTERVAL 30 DAY THEN 'Expiring'
               WHEN l.End_Date < CURDATE() THEN 'Expired'
               ELSE 'Active'
           END AS Status
    FROM Lease l
    JOIN Tenant u ON l.Tenant_ID = u.Tenant_ID
    JOIN Office_Space o ON l.Office_Space_ID = o.Office_Space_ID
    WHERE l.End_Date <= CURDATE() + INTERVAL 30 DAY
";
$result = mysqli_query($db_connection, $query);
$lease_expirations = [];

while ($row = mysqli_fetch_assoc($result)) {
    $lease_expirations[] = [
        'FullName' => $row['FirstName'] . ' ' . $row['MiddleName'] . ' ' . $row['LastName'],
        'OfficeID' => $row['Office_Space_ID'],
        'EndDate' => $row['End_Date'],
        'Status' => $row['Status']
    ];
}

echo json_encode(['lease_expirations' => $lease_expirations]);
?>
