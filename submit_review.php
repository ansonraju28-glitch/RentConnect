<?php
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get data from the form
    $userId = $_POST['userid'];
    $reviewText = mysqli_real_escape_string($conn, $_POST['reviewText']);
    $rating = (int)$_POST['rating'];
    $house_id = (int)$_POST['house_id'];
    echo $userId;

    // Prepare SQL query to insert review into the database
    $sql = "INSERT INTO tbl_reviews (house_id, user_id, rating, review_text) 
            VALUES ('$house_id', '$userId', '$rating', '$reviewText')";

    // Initialize response array
    $response = [];

    if (mysqli_query($conn, $sql)) {
        // If query is successful, return success
        $response['success'] = true;
    } else {
        // If query fails, return failure
        $response['success'] = false;
        $response['message'] = 'Failed to submit review.';
    }

    // Return response as JSON
    echo json_encode($response);
    exit;

} else {
    // Handle invalid request method
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
    echo json_encode($response);
    exit;
}
?>
