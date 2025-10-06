<?php
// Start the session and include the database connection
session_start();
include('connection.php');

// Get the parameters from the URL (house_id, customer_id, and owner_id)
$house_id = isset($_GET['house_id']) ? $_GET['house_id'] : '';
$customer_id = isset($_GET['customer_id']) ? $_GET['customer_id'] : '';
$owner_id = isset($_GET['owner_id']) ? $_GET['owner_id'] : '';

// Check if the required parameters are provided
if ($house_id && $customer_id && $owner_id) {
    // Prepare the SQL query to get the messages between the user and the owner for the given house
    $sql = "
    SELECT cm.message_id, cm.message, cm.sender_id, cm.created_at, u.Name AS sender_name
    FROM reply_messages_tbl cm
    LEFT JOIN owner_tbl u ON cm.sender_id = u.ownerid
    LEFT JOIN user_tbl o ON cm.sender_id = o.user_id
    WHERE cm.house_id = ? AND (
        (cm.sender_id = ? AND cm.receiver_id = ?)
        OR (cm.sender_id = ? AND cm.receiver_id = ?)
    )
    ORDER BY cm.created_at ASC";

    // Prepare the statement
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiiii", $house_id, $customer_id, $owner_id, $owner_id, $customer_id);
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();

    // Initialize an array to hold the messages
    $messages = [];

    // Fetch the messages and add them to the array
    while ($row = $result->fetch_assoc()) {
        $messages[] = [
            'message_id' => $row['message_id'],
            'message' => $row['message'],
            'sender_id' => $row['sender_id'],
            'sender_name' => $row['sender_name'],
            'created_at' => $row['created_at']
        ];
    }

    // Return the messages as a JSON response
    echo json_encode($messages);

} else {
    // If the required parameters are not set, return an error
    echo json_encode(['error' => 'Missing parameters']);
}

// Close the connection
$conn->close();
?>

