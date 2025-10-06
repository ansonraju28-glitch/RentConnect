<?php
include('connection.php');

if (isset($_POST['house_id'])) {
    // Debugging: Check if the data is coming through correctly
    var_dump($_POST);  // This will output the entire POST array to check the values

    $house_id = $_POST['house_id'];
    $sender_id = $_POST['sender_id'];  // ID of the sender (user or owner)
    $receiver_id = $_POST['receiver_id'];  // ID of the receiver (user or owner)
    $sender_type = $_POST['sender_type'];  // 'user' or 'owner'
    $receiver_type = $_POST['receiver_type'];  // 'user' or 'owner'
    $message = $_POST['message'];  // Message content

    // Step 1: Check if there is an existing chat between this customer and owner
    $sql_check_chat = "SELECT chat_id FROM chat_tbl WHERE user_id = ? AND ownerid = ?";
    $stmt_check_chat = $conn->prepare($sql_check_chat);
    $stmt_check_chat->bind_param("ii", $sender_id, $receiver_id);
    $stmt_check_chat->execute();
    $result_check_chat = $stmt_check_chat->get_result();

    if ($result_check_chat->num_rows > 0) {
        // If a chat exists, use the existing chat_id
        $chat_row = $result_check_chat->fetch_assoc();
        $chat_id = $chat_row['chat_id'];
    } else {
        // If no chat exists, insert a new entry in chat_tbl
        $sql_insert_chat = "INSERT INTO chat_tbl (user_id, ownerid) VALUES (?, ?)";
        $stmt_insert_chat = $conn->prepare($sql_insert_chat);
        $stmt_insert_chat->bind_param("ii", $sender_id, $receiver_id);

        if ($stmt_insert_chat->execute()) {
            // Get the last inserted chat_id
            $chat_id = $stmt_insert_chat->insert_id;
        } else {
            echo "Error creating new chat.";
            exit;
        }
    }

    // Step 2: Insert the message into chat_messages_tbl
    $sql_insert_message = "INSERT INTO chat_messages_tbl (chat_id, house_id, sender_id, receiver_id, sender_type, receiver_type, message) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt_insert_message = $conn->prepare($sql_insert_message);
    $stmt_insert_message->bind_param("iiissss", $chat_id, $house_id, $sender_id, $receiver_id, $sender_type, $receiver_type, $message);

    if ($stmt_insert_message->execute()) {
        echo "Message sent!";
    } else {
        echo "Error sending message.";
    }
}
?>
