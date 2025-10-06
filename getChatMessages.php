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

    // Step 1: Retrieve the chat_id from chat_tbl based on the customer and owner
    $sql_get_chat_id = "SELECT chat_id FROM chat_tbl WHERE user_id = ? AND ownerid = ?";
    $stmt_get_chat_id = $conn->prepare($sql_get_chat_id);
    $stmt_get_chat_id->bind_param("ii", $customer_id, $owner_id);
    $stmt_get_chat_id->execute();
    $result_chat_id = $stmt_get_chat_id->get_result();

    if ($result_chat_id->num_rows > 0) {
        // Fetch the chat_id
        $chat_row = $result_chat_id->fetch_assoc();
        $chat_id = $chat_row['chat_id'];

        // Step 2: Fetch messages from both reply_messages_tbl and chat_messages_tbl
        $sql = "
        SELECT cm.message_id, cm.message, cm.sender_id, cm.created_at, u.Name AS sender_name, 'chat_messages' AS source
        FROM chat_messages_tbl cm
        LEFT JOIN user_tbl u ON cm.sender_id = u.user_id
        LEFT JOIN owner_tbl o ON cm.sender_id = o.ownerid
        WHERE cm.house_id = ? AND cm.chat_id = ?

        UNION ALL

        SELECT rm.reply_id AS message_id, rm.message, rm.sender_id, rm.created_at, o.Name AS sender_name, 'reply_messages' AS source
        FROM reply_messages_tbl rm
        LEFT JOIN user_tbl u ON rm.sender_id = u.user_id
        LEFT JOIN owner_tbl o ON rm.sender_id = o.ownerid
        WHERE rm.house_id = ? AND rm.chat_id = ?

        ORDER BY created_at ASC"; // Sorting by created_at for chronological order

        // Prepare the statement
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiii", $house_id, $chat_id, $house_id, $chat_id);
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
                'created_at' => $row['created_at'],
                'source' => $row['source'] // To identify whether the message is from 'chat_messages' or 'reply_messages'
            ];
        }

        // Return the messages as a JSON response
        echo json_encode($messages);

    } else {
        // If no chat is found, return an error
        echo json_encode(['error' => 'No chat found between this customer and owner']);
    }

} else {
    // If the required parameters are not set, return an error
    echo json_encode(['error' => 'Missing parameters']);
}

// Close the connection
$conn->close();
?>
