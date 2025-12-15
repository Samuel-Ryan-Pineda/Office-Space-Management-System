<?php
include 'database.php'; 

// Check if the necessary data is provided
if (isset($_POST['action']) && isset($_POST['invoice_id'])) {
    // Get the invoice ID and action (mark_paid or mark_unpaid) from the request
    $invoiceId = $_POST['invoice_id'];
    $action = $_POST['action'];

    // Sanitize input to prevent SQL injection
    $invoiceId = mysqli_real_escape_string($db_connection, $invoiceId);
    $action = mysqli_real_escape_string($db_connection, $action);

    // Prepare the SQL query based on the action
    if ($action == 'mark_paid') {
        // Get the current date for Date_Paid
        $paidDate = date('Y-m-d');

        // Mark invoice as paid and set the Date_Paid
        $updateStatusSql = "
            UPDATE Billing 
            SET Payment_Status = 'Paid', Date_Paid = '$paidDate' 
            WHERE Billing_ID = ?
        ";
    } elseif ($action == 'mark_unpaid') {
        // Mark invoice as unpaid and reset Date_Paid
        $updateStatusSql = "
            UPDATE Billing 
            SET Payment_Status = 'Unpaid', Date_Paid = NULL 
            WHERE Billing_ID = ?
        ";
    } else {
        // Invalid action, respond with an error
        echo json_encode(['error' => 'Invalid action']);
        exit();
    }

    // Prepare the SQL statement and bind the parameters
    if ($stmt = mysqli_prepare($db_connection, $updateStatusSql)) {
        // Bind the invoice ID to the statement
        mysqli_stmt_bind_param($stmt, 'i', $invoiceId);

        // Execute the query
        if (mysqli_stmt_execute($stmt)) {
            // Check if the update was successful and return the new status
            if ($action == 'mark_paid') {
                echo json_encode(['status' => 'Paid']);
            } else {
                echo json_encode(['status' => 'Unpaid']);
            }
        } else {
            // Query execution failed, send an error response
            echo json_encode(['error' => 'Error updating payment status']);
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        // Prepared statement failed, send an error response
        echo json_encode(['error' => 'Failed to prepare the SQL query']);
    }

} else {
    // Missing data in the request
    echo json_encode(['error' => 'Missing required data']);
}
?>

