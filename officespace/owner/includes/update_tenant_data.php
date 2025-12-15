<?php
// Include the database connection
include('database.php');

// Set the header for JSON response
header('Content-Type: application/json');

// Get data from the form submission
$tenantID = $_POST['Tenant_ID'];
$lastName = $_POST['LastName'];
$firstName = $_POST['FirstName'];
$middleName = $_POST['MiddleName'];
$TenantAddress = $_POST['TenantAddress'];
$nationality = $_POST['Nationality'];
$email = $_POST['Email'];
$phone = $_POST['Phone'];
$officeSpaceID = $_POST['Office_Space_ID'];
$startDate = $_POST['Start_Date'];
$endDate = $_POST['End_Date'];

// Start a transaction to ensure data consistency
mysqli_begin_transaction($db_connection);

try {
    // Step 1: Update the tenant's information in the Tenant table
    $updateTenantQuery = "UPDATE Tenant SET 
                        LastName = ?, 
                        FirstName = ?, 
                        MiddleName = ?, 
                        TenantAddress = ?, 
                        Nationality = ?, 
                        Email = ?, 
                        Phone = ? 
                        WHERE Tenant_ID = ?";
    
    $stmt = mysqli_prepare($db_connection, $updateTenantQuery);
    mysqli_stmt_bind_param($stmt, 'sssssssi', $lastName, $firstName, $middleName, $TenantAddress, $nationality, $email, $phone, $tenantID);
    $stmt->execute();

    // Step 2: Check if the tenant's office space or dates have changed
    // Get the current office space ID and lease dates from the Lease table
    $queryCurrentLease = "SELECT Office_Space_ID, Start_Date, End_Date FROM Lease WHERE Tenant_ID = ?";
    $stmtCurrentLease = mysqli_prepare($db_connection, $queryCurrentLease);
    mysqli_stmt_bind_param($stmtCurrentLease, 'i', $tenantID);
    mysqli_stmt_execute($stmtCurrentLease);
    $result = mysqli_stmt_get_result($stmtCurrentLease);
    $currentLease = mysqli_fetch_assoc($result);

    $currentOfficeSpaceID = $currentLease['Office_Space_ID'];
    $currentStartDate = $currentLease['Start_Date'];
    $currentEndDate = $currentLease['End_Date'];

    // Step 3: Update Lease table if office space or dates have changed
    if ($currentOfficeSpaceID != $officeSpaceID || $currentStartDate != $startDate || $currentEndDate != $endDate) {
        // Update the Lease table with new office space and dates
        $updateLeaseQuery = "UPDATE Lease SET 
                             Office_Space_ID = ?, 
                             Start_Date = ?, 
                             End_Date = ? 
                             WHERE Tenant_ID = ?";
        $stmtLease = mysqli_prepare($db_connection, $updateLeaseQuery);
        mysqli_stmt_bind_param($stmtLease, 'issi', $officeSpaceID, $startDate, $endDate, $tenantID);
        mysqli_stmt_execute($stmtLease);

        // Step 4: Update the availability status of the office spaces
        // Set the old office space to 'Available' if it was changed
        if ($currentOfficeSpaceID != $officeSpaceID) {
            $updateOldSpaceQuery = "UPDATE office_space SET Availability_Status = 'Available' WHERE Office_Space_ID = ?";
            $stmtOldSpace = mysqli_prepare($db_connection, $updateOldSpaceQuery);
            mysqli_stmt_bind_param($stmtOldSpace, 'i', $currentOfficeSpaceID);
            mysqli_stmt_execute($stmtOldSpace);

            // Set the new office space to 'Occupied'
            $updateNewSpaceQuery = "UPDATE office_space SET Availability_Status = 'Occupied' WHERE Office_Space_ID = ?";
            $stmtNewSpace = mysqli_prepare($db_connection, $updateNewSpaceQuery);
            mysqli_stmt_bind_param($stmtNewSpace, 'i', $officeSpaceID);
            mysqli_stmt_execute($stmtNewSpace);
        }
    }

    // Commit transaction
    mysqli_commit($db_connection);

    // Return a success response
    echo json_encode(['status' => 'success', 'message' => 'Tenant updated successfully.']);
} catch (Exception $e) {
    // Rollback transaction in case of error
    mysqli_rollback($db_connection);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

// Close database connection
mysqli_close($db_connection);
?>