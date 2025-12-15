<?php
// Include the database connection
include('../includes/database.php');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check for empty fields before proceeding
    if (empty($_POST['tenant_id']) || empty($_POST['type']) || empty($_POST['description']) || empty($_POST['priority']) || empty($_POST['request_date'])) {
        echo "All fields are required.";
        exit;  // Stop execution if required fields are missing
    }

    // Get the form data
    $tenant_id = $_POST['tenant_id'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];
    $request_date = $_POST['request_date'];
    $status = $_POST['status'];

    // Find the Office_Space_ID (since it's not part of the form, assuming it comes from Lease table)
    $lease_query = "SELECT Office_Space_ID FROM Lease WHERE Tenant_ID = $tenant_id LIMIT 1";
    $lease_result = mysqli_query($db_connection, $lease_query);

    if (mysqli_num_rows($lease_result) > 0) {
        $lease_row = mysqli_fetch_assoc($lease_result);
        $office_space_id = $lease_row['Office_Space_ID'];

        // Insert the request into the Request table
        $insert_query = "INSERT INTO Request (Tenant_ID, Office_Space_ID, Request_Date, Description, Status, Type, Priority) 
                         VALUES ('$tenant_id', '$office_space_id', '$request_date', '$description', '$status', '$type', '$priority')";
        
        if (mysqli_query($db_connection, $insert_query)) {
            echo "success";  // Respond with success message
        } else {
            echo "Error: " . mysqli_error($db_connection);  // Respond with error message
        }
    } else {
        echo "No lease found for this tenant!";  // Respond with error if lease not found
    }
} else {
    echo "Invalid request method.";  // Respond with error if request method is incorrect
}
?>
