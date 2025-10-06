<?php
// Start the session and include the database connection
session_start();
include('connection.php');
$messid = $_SESSION['message_id'];  // Assuming this is the original message ID for replies

// Get the posted data from the AJAX request
$house_id = $_POST['house_id'];
$sender_id = $_POST['sender_id'];  // ID of the sender
$receiver_id = $_POST['receiver_id'];  // ID of the receiver
$sender_type = $_POST['sender_type'];  // 'user' or 'owner'
$receiver_type = $_POST['receiver_type'];  // 'user' or 'owner'
$message = $_POST['message'];  // Message content

// Check if the message is not empty
if (!empty($message)) {
    // Step 1: Check if there is an existing chat between the customer and the property owner
    $sql_check_chat = "SELECT chat_id FROM chat_tbl WHERE user_id = ? AND ownerid = ?";
    $stmt_check_chat = $conn->prepare($sql_check_chat);
    $stmt_check_chat->bind_param("ii", $receiver_id, $sender_id);
    $stmt_check_chat->execute();
    $result_check_chat = $stmt_check_chat->get_result();

    if ($result_check_chat->num_rows > 0) {
        // If a chat exists, get the existing chat_id
        $chat_row = $result_check_chat->fetch_assoc();
        $chat_id = $chat_row['chat_id'];
    } else {
        // If no chat exists, create a new entry in chat_tbl
        $sql_insert_chat = "INSERT INTO chat_tbl (user_id, ownerid) VALUES (?, ?)";
        $stmt_insert_chat = $conn->prepare($sql_insert_chat);
        $stmt_insert_chat->bind_param("ii", $receiver_id, $sender_id);

        if ($stmt_insert_chat->execute()) {
            // Get the chat_id of the newly created chat
            $chat_id = $stmt_insert_chat->insert_id;
        } else {
            echo "Error creating new chat.";
            exit;
        }
    }

    // Step 2: Insert the reply message into the reply_messages_tbl using the chat_id
    $sql_insert_message = "INSERT INTO reply_messages_tbl (chat_id, sender_id, receiver_id, sender_type, receiver_type, message, house_id) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt_insert_message = $conn->prepare($sql_insert_message);
    $stmt_insert_message->bind_param("iiisssi", $chat_id, $sender_id, $receiver_id, $sender_type, $receiver_type, $message, $house_id);

    if ($stmt_insert_message->execute()) {
        echo "Message sent successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Message cannot be empty.";
}
?>
