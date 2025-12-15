<?php
error_reporting(E_ALL); // Enable error reporting for debugging
ini_set('display_errors', 1); // Display errors to the browser

require 'owner/includes/database.php';

header('Content-Type: application/json'); // Ensure JSON response

$response = array('success' => false, 'message' => ''); // Default response

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = 'Admin';
    $lastName = mysqli_real_escape_string($db_connection, $_POST['last_name']);
    $firstName = mysqli_real_escape_string($db_connection, $_POST['first_name']);
    $middleName = mysqli_real_escape_string($db_connection, $_POST['middle_name']);
    $address = mysqli_real_escape_string($db_connection, $_POST['address']);
    $email = mysqli_real_escape_string($db_connection, $_POST['email']);
    $phone = mysqli_real_escape_string($db_connection, $_POST['phone']);
    $password = mysqli_real_escape_string($db_connection, $_POST['password']);
    $confirmPassword = mysqli_real_escape_string($db_connection, $_POST['confirm_password']);

    if (empty($lastName) || empty($firstName) || empty($address) || empty($email) || empty($phone) || empty($password) || empty($confirmPassword)) {
        $response['message'] = 'All fields are required!';
        echo json_encode($response); // Send JSON response
        exit;
    }

    if ($password !== $confirmPassword) {
        $response['message'] = 'Passwords do not match!';
        echo json_encode($response); // Send JSON response
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $emailCheckQuery = "SELECT * FROM Admin WHERE Email = '$email'";
    $emailCheckResult = mysqli_query($db_connection, $emailCheckQuery);
    if (mysqli_num_rows($emailCheckResult) > 0) {
        $response['message'] = 'Email is already registered!';
        echo json_encode($response); // Send JSON response
        exit;
    }

    // Check if phone number already exists
    $phoneCheckQuery = "SELECT * FROM Admin WHERE Phone = '$phone'";
    $phoneCheckResult = mysqli_query($db_connection, $phoneCheckQuery);
    if (mysqli_num_rows($phoneCheckResult) > 0) {
        $response['message'] = 'Phone number is already registered!';
        echo json_encode($response); // Send JSON response
        exit;
    }

    $query = "INSERT INTO Admin (Role, LastName, FirstName, MiddleName, AdminAddress, Email, Phone, Password) 
              VALUES ('$role', '$lastName', '$firstName', '$middleName', '$address', '$email', '$phone', '$hashedPassword')";

    if (mysqli_query($db_connection, $query)) {
        $response['success'] = true;
        $response['message'] = 'Account created successfully!';
    } else {
        // Catch any other database errors and return them
        $error = mysqli_error($db_connection);
        $response['message'] = 'Error creating account: ' . $error;
    }

    // Send the response as JSON
    echo json_encode($response);
}
?>
