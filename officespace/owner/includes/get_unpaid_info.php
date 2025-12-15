<?php
include 'database.php';

$query = "
    SELECT u.FirstName, u.LastName, b.Amount, b.Due_Date, b.Payment_Status
    FROM Billing b
    JOIN Lease l ON b.Lease_ID = l.Lease_ID
    JOIN Tenant u ON l.Tenant_ID = u.Tenant_ID
    WHERE (b.Payment_Status = 'Unpaid' OR b.Payment_Status = 'Overdue')
";
$result = mysqli_query($db_connection, $query);
$unpaid_overdue_tenants = [];

while ($row = mysqli_fetch_assoc($result)) {
    $unpaid_overdue_tenants[] = [
        'TenantName' => $row['FirstName'] . ' ' . $row['LastName'],
        'AmountDue' => $row['Amount'],
        'DueDate' => $row['Due_Date'],
        'Status' => $row['Payment_Status']
    ];
}

echo json_encode(['unpaid_overdue_tenants' => $unpaid_overdue_tenants]);
?>
