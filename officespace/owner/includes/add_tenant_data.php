<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lastName = mysqli_real_escape_string($db_connection, $_POST['LastName']);
    $firstName = mysqli_real_escape_string($db_connection, $_POST['FirstName']);
    $middleName = mysqli_real_escape_string($db_connection, $_POST['MiddleName']);
    $tenantAddress = mysqli_real_escape_string($db_connection, $_POST['TenantAddress']);
    $nationality = mysqli_real_escape_string($db_connection, $_POST['Nationality']); 
    $email = mysqli_real_escape_string($db_connection, $_POST['Email']);
    $phone = mysqli_real_escape_string($db_connection, $_POST['Phone']);
    $officeSpaceID = mysqli_real_escape_string($db_connection, $_POST['Office_Space_ID']);
    $startDate = mysqli_real_escape_string($db_connection, $_POST['Start_Date']);
    $endDate = mysqli_real_escape_string($db_connection, $_POST['End_Date']);

    $profileImagePath = 'img/default-image.jpg';
    if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../img/';
        $fileName = uniqid() . '_' . basename($_FILES['profileImage']['name']); 
        $filePath = $uploadDir . $fileName;

        if (getimagesize($_FILES['profileImage']['tmp_name']) !== false) {
            if (move_uploaded_file($_FILES['profileImage']['tmp_name'], $filePath)) {
                $profileImagePath = $filePath;
            }
        }
    }

    // Check if email already exists in the database
    $emailCheckQuery = "SELECT Tenant_ID FROM Tenant WHERE Email = ?";
    $emailStmt = mysqli_prepare($db_connection, $emailCheckQuery);
    mysqli_stmt_bind_param($emailStmt, "s", $email);
    mysqli_stmt_execute($emailStmt);
    mysqli_stmt_store_result($emailStmt);

    if (mysqli_stmt_num_rows($emailStmt) > 0) {
        echo json_encode(["status" => "error", "message" => "The email address already exists in the database."]);
        mysqli_stmt_close($emailStmt);
        exit;
    }
    mysqli_stmt_close($emailStmt);

    // Check if phone already exists in the database
    $phoneCheckQuery = "SELECT Tenant_ID FROM Tenant WHERE Phone = ?";
    $phoneStmt = mysqli_prepare($db_connection, $phoneCheckQuery);
    mysqli_stmt_bind_param($phoneStmt, "s", $phone);
    mysqli_stmt_execute($phoneStmt);
    mysqli_stmt_store_result($phoneStmt);

    if (mysqli_stmt_num_rows($phoneStmt) > 0) {
        echo json_encode(["status" => "error", "message" => "The phone number already exists in the database."]);
        mysqli_stmt_close($phoneStmt);
        exit;
    }
    mysqli_stmt_close($phoneStmt);

    // Insert new tenant
    $query = "INSERT INTO Tenant (LastName, FirstName, MiddleName, TenantAddress, Nationality, Email, Phone, Profile_Image, Role) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'tenant')";

    if ($stmt = mysqli_prepare($db_connection, $query)) {
    mysqli_stmt_bind_param($stmt, "ssssssss", $lastName, $firstName, $middleName, $tenantAddress, $nationality, $email, $phone, $profileImagePath);

        if (mysqli_stmt_execute($stmt)) {
            $tenantID = mysqli_insert_id($db_connection);

            $leaseQuery = "INSERT INTO Lease (Tenant_ID, Office_Space_ID, Start_Date, End_Date)
                           VALUES (?, ?, ?, ?)";
            $leaseStmt = mysqli_prepare($db_connection, $leaseQuery);
            mysqli_stmt_bind_param($leaseStmt, "iiss", $tenantID, $officeSpaceID, $startDate, $endDate);

            if (mysqli_stmt_execute($leaseStmt)) {
                $updateOfficeSpaceQuery = "UPDATE Office_Space SET availability_status = 'Occupied' WHERE Office_Space_ID = ?";
                $updateStmt = mysqli_prepare($db_connection, $updateOfficeSpaceQuery);
                mysqli_stmt_bind_param($updateStmt, "i", $officeSpaceID);

                if (mysqli_stmt_execute($updateStmt)) {
                    echo json_encode(["status" => "success", "message" => "Tenant added successfully and office space updated to 'Occupied'."]);
                } else {
                    echo json_encode(["status" => "error", "message" => "Error updating office space: " . mysqli_error($db_connection)]);
                }
                mysqli_stmt_close($updateStmt);
            } else {
                echo json_encode(["status" => "error", "message" => "Error inserting lease information: " . mysqli_error($db_connection)]);
            }
            mysqli_stmt_close($leaseStmt);
        } else {
            echo json_encode(["status" => "error", "message" => "Error inserting tenant: " . mysqli_error($db_connection)]);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(["status" => "error", "message" => "Error preparing statement: " . mysqli_error($db_connection)]);
    }
}
?>
