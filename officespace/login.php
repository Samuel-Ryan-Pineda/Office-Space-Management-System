<?php
session_start();
include('owner/includes/database.php'); // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Debugging: Log POST data
    error_log('POST data received: ' . print_r($_POST, true));

    // Collect email or phone and password
    $emailOrPhone = mysqli_real_escape_string($db_connection, $_POST['email']);
    $password = mysqli_real_escape_string($db_connection, $_POST['password']);

    // Check if the email or phone exists in the Admin table
    $query = "SELECT * FROM Admin WHERE Email = '$emailOrPhone' OR Phone = '$emailOrPhone' LIMIT 1";
    $result = mysqli_query($db_connection, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Check if the password is correct
        if (password_verify($password, $user['Password'])) {
            // Login successful, start session
            $_SESSION['Admin_id'] = $user['Admin_id'];
            $_SESSION['role'] = $user['Role'];
            echo 'Success'; // Respond with success message
            exit;
        } else {
            // Incorrect password
            echo 'Incorrect password'; // Respond with error message
            exit;
        }
    } else {
        // Email or phone not found
        echo 'Email or Phone not found'; // Respond with error message
        exit;
    }
}
?>
