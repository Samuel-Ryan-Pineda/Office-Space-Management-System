<?php
// Include your database connection
include('database.php');  // Adjust path if necessary

// Check if the 'id' parameter is passed in the POST request
if (isset($_POST['id'])) {
    // Get the invoice ID from the POST request
    $invoiceId = $_POST['id'];

    // Prepare the SQL query to delete the payment record
    $deleteQuery = "DELETE FROM Billing WHERE Billing_ID = ?";

    // Initialize prepared statement
    if ($stmt = $db_connection->prepare($deleteQuery)) {
        // Bind the invoice ID to the prepared statement
        $stmt->bind_param("i", $invoiceId);

        // Execute the delete query
        if ($stmt->execute()) {
            // If the query executed successfully, return success
            echo "success";
        } else {
            // If there was an error executing the query
            echo "Error deleting record: " . $stmt->error;
        }

        // Close the prepared statement
        $stmt->close();
    } else {
        // If there was an issue preparing the statement
        echo "Error preparing query: " . $db_connection->error;
    }

    // Close the database connection
    $db_connection->close();
} else {
    // If 'id' is not set in the POST request, return an error
    echo "Error: No invoice ID provided.";
}
?>
