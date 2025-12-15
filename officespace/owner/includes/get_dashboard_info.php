<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'database.php';

// Query to count the number of tenants and office spaces
$query = "SELECT
    SUM(CASE WHEN Availability_Status = 'Available' THEN 1 ELSE 0 END) as available,
    SUM(CASE WHEN Availability_Status = 'Occupied' THEN 1 ELSE 0 END) as occupied,
    (SELECT COUNT(*) FROM Tenant WHERE role = 'Tenant') as totalTenants,
    (SELECT COUNT(*) FROM office_space) as totalOffices
FROM office_space";

$result = mysqli_query($db_connection, $query);
$data = mysqli_fetch_assoc($result);

// Query to get monthly revenue for paid bills
$query_revenue = "SELECT 
    DATE_FORMAT(Date_Paid, '%Y-%m') AS month, 
    SUM(Amount) AS revenue 
FROM billing 
WHERE Payment_Status = 'Paid'
GROUP BY DATE_FORMAT(Date_Paid, '%Y-%m')
ORDER BY DATE_FORMAT(Date_Paid, '%Y-%m') ASC";

$result_revenue = mysqli_query($db_connection, $query_revenue);

// Check if the query was successful and has data
if (!$result_revenue) {
    // Handle query failure or no data scenario
    $revenue_data = [];
} else {
    $revenue_data = [];
    while ($row = mysqli_fetch_assoc($result_revenue)) {
        $revenue_data[] = $row;
    }
}

// Add revenue data to the main data array
$data['revenue'] = $revenue_data;

// Ensure total revenue for the current year and current month is handled
$currentYear = date('Y');
$currentMonth = date('Y-m');

// Initialize the revenue variables
$currentMonthRevenue = 0;
$totalYearRevenue = 0;

// Check if we have any revenue data
if (!empty($revenue_data)) {
    // Loop through the revenue data and calculate current month and total year revenue
    foreach ($revenue_data as $row) {
        if ($row['month'] == $currentMonth) {
            $currentMonthRevenue = (float) $row['revenue'];
        }
        if (substr($row['month'], 0, 4) == $currentYear) {
            $totalYearRevenue += (float) $row['revenue'];
        }
    }
}

// Add the calculated revenue values to the data array
$data['currentMonthRevenue'] = $currentMonthRevenue;
$data['totalYearRevenue'] = $totalYearRevenue;

// Return the data as JSON
header('Content-Type: application/json');
echo json_encode($data); // Output JSON
?>
