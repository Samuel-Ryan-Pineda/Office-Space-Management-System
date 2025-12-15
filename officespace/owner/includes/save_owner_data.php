<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data and escape special characters to prevent SQL injection
    $lastName = mysqli_real_escape_string($db_connection, $_POST['LastName']);
    $firstName = mysqli_real_escape_string($db_connection, $_POST['FirstName']);
    $middleName = mysqli_real_escape_string($db_connection, $_POST['MiddleName']);
    $ownerAddress = mysqli_real_escape_string($db_connection, $_POST['OwnerAddress']);
    $nationality = mysqli_real_escape_string($db_connection, $_POST['Nationality']);
    $email = mysqli_real_escape_string($db_connection, $_POST['Email']);
    $phone = mysqli_real_escape_string($db_connection, $_POST['Phone']);
    $buildingOwnershipName = mysqli_real_escape_string($db_connection, $_POST['Building_Ownership_Name']);
    $buildingLocation = mysqli_real_escape_string($db_connection, $_POST['Building_Location']);

    // Default profile image path
    $profileImagePath = 'img/default-image.jpg';

    if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../img/';
        $fileName = uniqid() . '_' . basename($_FILES['profileImage']['name']); 

        // Remove the ../ if it's part of the file name
        if (strpos($fileName, '../img/') === 0) {
            $fileName = substr($fileName, 7);
        }

        $filePath = $uploadDir . $fileName;

        if (getimagesize($_FILES['profileImage']['tmp_name']) !== false) {
            if (move_uploaded_file($_FILES['profileImage']['tmp_name'], $filePath)) {
                $profileImagePath = $filePath;
            }
        }
    } else {
        // If no image is uploaded, check the database for the owner's current image
        $checkOwnerQuery = "SELECT Profile_Image FROM Owner LIMIT 1";
        $checkOwnerResult = mysqli_query($db_connection, $checkOwnerQuery);

        if (mysqli_num_rows($checkOwnerResult) > 0) {
            $ownerData = mysqli_fetch_assoc($checkOwnerResult);
            // If there's an existing image in the database, use it
            if (!empty($ownerData['Profile_Image']) && file_exists($ownerData['Profile_Image'])) {
                $profileImagePath = $ownerData['Profile_Image'];
            }
        }
    }

    // Check if there's already an existing owner in the database (there should only be one)
    $checkOwnerQuery = "SELECT Owner_ID FROM Owner LIMIT 1";
    $checkOwnerResult = mysqli_query($db_connection, $checkOwnerQuery);

    if (mysqli_num_rows($checkOwnerResult) > 0) {
        // If an owner exists, update the existing record
        $updateQuery = "UPDATE Owner SET 
            LastName = ?, 
            FirstName = ?, 
            MiddleName = ?, 
            OwnerAddress = ?, 
            Nationality = ?, 
            Email = ?, 
            Phone = ?, 
            Building_Ownership_Name = ?, 
            Building_Location = ?, 
            Profile_Image = ?
            WHERE Owner_ID = (SELECT Owner_ID FROM Owner LIMIT 1)";  // Ensure update on the only record

        if ($stmt = mysqli_prepare($db_connection, $updateQuery)) {
            mysqli_stmt_bind_param($stmt, "ssssssssss", $lastName, $firstName, $middleName, $ownerAddress, $nationality, $email, $phone, $buildingOwnershipName, $buildingLocation, $profileImagePath);

            if (mysqli_stmt_execute($stmt)) {
                echo json_encode(["status" => "success", "message" => "Owner information updated successfully!"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Error updating owner information: " . mysqli_error($db_connection)]);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode(["status" => "error", "message" => "Error preparing statement: " . mysqli_error($db_connection)]);
        }
    } else {
        // If no owner exists, insert a new record
        $insertQuery = "INSERT INTO Owner (LastName, FirstName, MiddleName, OwnerAddress, Nationality, Email, Phone, Building_Ownership_Name, Building_Location, Profile_Image) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($db_connection, $insertQuery)) {
            mysqli_stmt_bind_param($stmt, "ssssssssss", $lastName, $firstName, $middleName, $ownerAddress, $nationality, $email, $phone, $buildingOwnershipName, $buildingLocation, $profileImagePath);

            if (mysqli_stmt_execute($stmt)) {
                echo json_encode(["status" => "success", "message" => "New owner record created successfully!"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Error inserting owner record: " . mysqli_error($db_connection)]);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode(["status" => "error", "message" => "Error preparing statement: " . mysqli_error($db_connection)]);
        }
    }
}
?>
