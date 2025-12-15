<?php
include_once 'database.php';

if (isset($_POST['phone'])) {
    $phone = mysqli_real_escape_string($db_connection, $_POST['phone']);
    $query = "SELECT Tenant_ID FROM Tenant WHERE Phone = ?";
    $stmt = mysqli_prepare($db_connection, $query);
    mysqli_stmt_bind_param($stmt, "s", $phone);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo json_encode(["exists" => true]);
    } else {
        echo json_encode(["exists" => false]);
    }

    mysqli_stmt_close($stmt);
}
?>