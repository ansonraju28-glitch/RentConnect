<?php
include 'connection.php';


$response = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $name = mysqli_real_escape_string($conn, $_POST['Name']);
    $contact = mysqli_real_escape_string($conn, $_POST['Contact']);

    $sql = "UPDATE user_tbl SET Name='$name', Contact='$contact' WHERE user_id='$user_id'";
    if (mysqli_query($conn, $sql)) {
        $response['status'] = 'success';
        $response['message'] = 'Profile updated successfully.';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Error updating profile: ' . mysqli_error($conn);
        error_log("SQL Error: " . mysqli_error($conn));  // Log the error
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
?>
