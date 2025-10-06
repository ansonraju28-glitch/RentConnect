<?php
session_start();
include 'connection.php';

$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $house_id = $_POST['house_id'];
    $customer_id=$_SESSION['user_id'];
    $payment_amount = $_POST['payment_amount'];
    $status = 'paid';
    $date = $_POST['date'];

    // Insert booking details into the booking table
    $sql = "INSERT INTO tbl_booking (house_id, customer_id, date, payment_amount, status) 
            VALUES ('$house_id', '$customer_id', '$date', '$payment_amount', '$status')";
    
    if (mysqli_query($conn, $sql)) {
        $response['status'] = 'success';
        $response['message'] = 'Booking successfully saved.';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Error saving booking: ' . mysqli_error($conn);
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
?>
