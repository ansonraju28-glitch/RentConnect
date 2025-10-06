<?php
include('Connection.php');

// Get the parameters from the request
$house_id = $_POST['house_id'];
$customer_id = $_POST['customer_id'];
$owner_id = $_POST['owner_id'];

// Update the messages to mark them as read
$sql = "UPDATE chat_messages_tbl 
        SET is_read = 1 
        WHERE house_id = '$house_id' AND receiver_id = '$owner_id' AND sender_id = '$customer_id' AND is_read = 0";
mysqli_query($conn, $sql);

// Optionally, return a success response
echo "Messages marked as read.";
?>
