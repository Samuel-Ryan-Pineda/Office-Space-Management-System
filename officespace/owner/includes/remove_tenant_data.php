<?php
// Include database configuration file
include_once 'database.php';

// Check if the tenant ID is set
if (isset($_POST['tenant_id'])) {
    $tenantID = $_POST['tenant_id'];

    // Start a transaction to ensure data integrity
    $db_connection->begin_transaction();

    try {
        // Retrieve the Lease_ID and Office_Space_ID before deleting records
        $leaseQuery = "SELECT Lease_ID, Office_Space_ID FROM Lease WHERE Tenant_ID = ?";
        if ($leaseStmt = $db_connection->prepare($leaseQuery)) {
            $leaseStmt->bind_param("i", $tenantID);
            $leaseStmt->execute();
            $leaseStmt->bind_result($leaseID, $officeSpaceID);
            $leaseStmt->fetch();
            $leaseStmt->close();
        } else {
            throw new Exception("Failed to prepare lease retrieval statement.");
        }

        // Step 1: Delete requests related to the tenant
        $requestQuery = "DELETE FROM Request WHERE Tenant_ID = ?";
        if ($requestStmt = $db_connection->prepare($requestQuery)) {
            $requestStmt->bind_param("i", $tenantID);
            if ($requestStmt->execute()) {
                $requestStmt->close();
            } else {
                throw new Exception("Error deleting request records.");
            }
        } else {
            throw new Exception("Failed to prepare request deletion statement.");
        }

        // Step 2: Delete the Billing record related to the lease
        $billingQuery = "DELETE FROM Billing WHERE Lease_ID = ?";
        if ($billingStmt = $db_connection->prepare($billingQuery)) {
            $billingStmt->bind_param("i", $leaseID);
            if ($billingStmt->execute()) {
                $billingStmt->close();
            } else {
                throw new Exception("Error deleting billing record.");
            }
        } else {
            throw new Exception("Failed to prepare billing deletion statement.");
        }

        // Step 3: Delete the Lease record
        $leaseDeleteQuery = "DELETE FROM Lease WHERE Lease_ID = ?";
        if ($leaseDeleteStmt = $db_connection->prepare($leaseDeleteQuery)) {
            $leaseDeleteStmt->bind_param("i", $leaseID);
            if ($leaseDeleteStmt->execute()) {
                $leaseDeleteStmt->close();
            } else {
                throw new Exception("Error deleting lease record.");
            }
        } else {
            throw new Exception("Failed to prepare lease deletion statement.");
        }

        // Step 4: Delete the Tenant record
        $tenantQuery = "DELETE FROM Tenant WHERE Tenant_ID = ?";
        if ($tenantStmt = $db_connection->prepare($tenantQuery)) {
            $tenantStmt->bind_param("i", $tenantID);
            if ($tenantStmt->execute()) {
                $tenantStmt->close();
            } else {
                throw new Exception("Error deleting tenant record.");
            }
        } else {
            throw new Exception("Failed to prepare tenant deletion statement.");
        }

        // Step 5: Update the office space availability status to 'Available'
        $updateQuery = "UPDATE office_space SET Availability_Status = 'Available' WHERE Office_Space_ID = ?";
        if ($updateStmt = $db_connection->prepare($updateQuery)) {
            $updateStmt->bind_param("i", $officeSpaceID);
            if ($updateStmt->execute()) {
                $updateStmt->close();
            } else {
                throw new Exception("Error updating office space availability.");
            }
        } else {
            throw new Exception("Failed to prepare office space availability update statement.");
        }

        // Commit the transaction
        $db_connection->commit();
        echo "Tenant and associated records removed successfully, lease deleted, office space updated to available, and requests deleted.";
    } catch (Exception $e) {
        // Rollback the transaction in case of an error
        $db_connection->rollback();
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Tenant ID not provided.";
}
?>
