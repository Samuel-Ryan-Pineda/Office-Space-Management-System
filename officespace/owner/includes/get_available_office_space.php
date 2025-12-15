<?php
include_once 'database.php';

$excludeID = $_GET['exclude'] ?? null; // Get the current office space ID to exclude

// Fetch available office spaces, excluding the current one
$query = "SELECT Office_Space_ID, Floor_Number FROM office_space WHERE Availability_Status = 'available' AND Office_Space_ID != '$excludeID'";

$result = mysqli_query($db_connection, $query);

$spaces = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Make sure to return both Office_Space_ID and Floor_Number
    $spaces[] = $row;
}

// Return the available spaces as JSON
echo json_encode($spaces);
?>
