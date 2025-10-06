<?php
session_start();
include('Connection.php');
$count = 0;
$gid = $_GET['gid'];
$id = $_GET['id'];

$sql = "SELECT DISTINCT u.Name,u.user_id, COUNT(ch.message_id) AS unread_count 
        FROM chat_messages_tbl ch 
        JOIN user_tbl u ON u.user_id = ch.sender_id 
        WHERE ch.receiver_id = '$id'AND house_id='$gid'
        GROUP BY u.Name";

$result = mysqli_query($conn, $sql);

?>


<!DOCTYPE html>
<html lang="en">

<head>

  <meta
    content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
    name="viewport" />
  <link
    rel="icon"
    href="adminstyle/img/kaiadmin/tenantologo.jpg"
    type="image/x-icon" />

  <title>Tenanto Agency</title>

  <!-- Bootstrap core CSS -->
  <link href="mainstyle/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">


  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="mainstyle/assets/css/fontawesome.css">
  <link rel="stylesheet" href="mainstyle/assets/css/templatemo-villa-agency.css">
  <link rel="stylesheet" href="mainstyle/assets/css/owl.css">
  <link rel="stylesheet" href="mainstyle/assets/css/animate.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
  <!--

TemplateMo 591 villa agency

https://templatemo.com/tm-591-villa-agency

-->
  <style>
    .btn .badge {
      position: relative;
      top: -25px;
      right: -35px;
      background-color: red;
      /* Red background */
      color: white;
      /* White text color */
      border-radius: 50%;
      /* Make it circular */
      padding: 5px 10px;
      /* Adjust size of the badge */
      font-size: 12px;
      /* Adjust font size */
      font-weight: bold;
      /* Make the text bold */
    }
  </style>
</head>

<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <div class="sub-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-md-8">
          <ul class="info">
            <li><i class="fa fa-envelope"></i> info@company.com</li>
            <li><i class="fa fa-map"></i> Acel Estate, First Floor, Chittoor
            Rd, Ernakulam, Kerala 682011</li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-4">
          <ul class="social-links">
            <li><a href="#"><i class="fab fa-facebook"></i></a></li>
            <li><a href="https://x.com/minthu" target="_blank"><i class="fab fa-twitter"></i></a></li>
            <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <!-- ***** Logo Start ***** -->
            <a href="index.php" class="logo">
                    <img
                src="adminstyle/img/kaiadmin/tenantologo.jpg"
                alt="navbar brand"
                class="navbar-brand"
                height="80"
                width="190"
              />
                    </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Menu Start ***** -->
            <ul class="nav">
              <li><a href="Owner_Home.php">Home</a></li>
              <li><a href="Owner_housegallery.php"  class="active">Added Properties</a></li>
              <li><a href="Owner_Houseadd.php">Add Property</a></li>
              <li><a href="Owner_booking.php">Booking</a></li>
            </ul>
            <a class='menu-trigger'>
              <span>Menu</span>
            </a>
            <!-- ***** Menu End ***** -->
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <!--<div class="page-heading header-text">-->
  <div class="container">
    <div class="row">
      <!--<div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Home</a>  /  Single Property</span>
          <h3>Single Property</h3>
        </div>-->
    </div>
  </div>
  </div>

  <div class="contact-page section">
    <div class="container">
      <div class="row">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th scope="col">Sl.No</th>
              <th scope="col">Customer Name</th>
              <th scope="col">Open Chat</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $count = 0;
            while ($row = mysqli_fetch_array($result)) {
              $count++;
              $customer_id = $row['user_id'];
              $sql_unreadcount = "SELECT  COUNT(ch.message_id) AS unread_count
                                  FROM chat_messages_tbl ch
                                  JOIN user_tbl u ON u.user_id = ch.sender_id
                                  WHERE ch.receiver_id = '$id'AND house_id='$gid' AND u.user_id='$customer_id' AND ch.is_read = 0
                                  GROUP BY u.Name";
              $result_unreadcount = mysqli_query($conn, $sql_unreadcount);
              if(mysqli_num_rows($result_unreadcount)>0){
                $unread_row=mysqli_fetch_assoc($result_unreadcount);
                $unread_count = $unread_row['unread_count']; // Get the unread message count
              }else{
                $unread_count = 0; // Get the unread message count
              }
             
            ?>
              <tr>
                <th scope="row"><?php echo $count; ?></th>
                <td><?php echo htmlspecialchars($row['Name']); ?></td>
                <td>
                  <button type="button" class="btn btn-success"
                    onclick="openChatBox(<?php echo $gid; ?>, <?php echo $customer_id; ?>, <?php echo $id; ?>)">
                    Chat
                    <?php if ($unread_count > 0) { ?>
                      <span class="badge badge-danger"><?php echo $unread_count; ?></span>
                    <?php } ?>
                  </button>
                </td>
              </tr>
            <?php } ?>
          </tbody>


        </table>
      </div>
    </div>
  </div>
  <div class="section best-deal">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="section-heading">
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="footer-no-gap">
    <div class="container">
      <div class="col-lg-12">
        <p><a rel="nofollow" href="https://templatemo.com" target="_blank"></a></p>
      </div>
    </div>

    <!-- Hidden Chat Box -->
    <div id="chatBox" style="display: none; position: fixed; bottom: 20px; right: 20px; width: 350px; height: 450px; border: none; background-color: #fff; border-radius: 15px; box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1); padding: 10px; z-index: 1000; transition: all 0.3s ease-in-out;">
      <div id="chatHeader" style="background-color: #4CAF50; color: white; padding: 15px; text-align: center; font-weight: bold; border-radius: 10px 10px 0 0;">
        Chat with Tenant
        <button onclick="closeChatBox()" style="background: none; border: none; color: white; font-size: 20px; float: right;">&times;</button>
      </div>
      <div id="chatMessages" style="height: 320px; overflow-y: auto; margin-bottom: 10px; padding: 10px; border-radius: 10px; background-color: #f9f9f9;">
        <!-- Messages will appear here -->
      </div>
      <div style="display: flex; gap: 10px; align-items: center;">
        <textarea id="chatInput" placeholder="Type your message..." style="width: 100%; height: 50px; border-radius: 5px; padding: 10px; border: 1px solid #ccc; box-sizing: border-box; resize: none;"></textarea>
        <!-- Send icon -->
        <button type="button" id="sendButton" style="background: none; border: none; cursor: pointer; padding: 10px;">
          <i class="fas fa-paper-plane" style="font-size: 24px; color: #007BFF;"></i>
        </button>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="mainstyle/vendor/jquery/jquery.min.js"></script>
  <script src="mainstyle/vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="mainstyle/assets/js/isotope.min.js"></script>
  <script src="mainstyle/assets/js/owl-carousel.js"></script>
  <script src="mainstyle/assets/js/counter.js"></script>
  <script src="mainstyle/assets/js/custom.js"></script>
  <script>
    function closeChatBox() {
      document.getElementById('chatBox').style.display = 'none';
    }

    function openChatBox(houseId, customerId, ownerId) {
      document.getElementById('chatBox').style.display = 'block';

      // Set the senderType and receiverType based on who is opening the chat
      var senderType = 'owner'; // or 'owner', depending on who is opening the chat
      var receiverType = senderType === 'owner' ? 'customer' : 'owner';

      // Load chat messages from the database
      loadChatMessages(houseId, customerId, ownerId);

      markMessagesAsRead(houseId, customerId, ownerId);

      // Set up the send button with the necessary parameters for message sending
      var sendButton = document.getElementById('sendButton');
      sendButton.setAttribute('onclick', `replyMessage(${houseId}, ${ownerId}, ${customerId}, '${senderType}', '${receiverType}')`);
    }

    function loadChatMessages(houseId, customerId, ownerId) {
      var chatMessages = document.getElementById('chatMessages');
      // AJAX request to fetch chat messages from the server
      var xhr = new XMLHttpRequest();
      xhr.open('GET', 'getChatMessages.php?house_id=' + houseId + '&customer_id=' + customerId + '&owner_id=' + ownerId, true);
      xhr.onload = function() {
        if (xhr.status === 200) {
          var messages = JSON.parse(xhr.responseText);
          chatMessages.innerHTML = ''; // Clear previous messages

          messages.forEach(function(msg) {
            var messageDiv = document.createElement('div');
            messageDiv.style.marginBottom = '15px';
            messageDiv.style.display = 'flex';
            messageDiv.style.alignItems = 'flex-start';

            var messageBubble = document.createElement('div');
            messageBubble.style.maxWidth = '70%';
            messageBubble.style.padding = '10px';
            messageBubble.style.borderRadius = '15px';
            messageBubble.style.marginLeft = msg.sender_id === ownerId ? 'auto' : '0';
            messageBubble.style.backgroundColor = msg.sender_id === ownerId ? '#c8e6c9' : '#e0f7fa';
            messageBubble.style.fontSize = '14px';
            messageBubble.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.1)';
            messageBubble.textContent = msg.sender_name + ': ' + msg.message;


            messageDiv.appendChild(messageBubble);
            chatMessages.appendChild(messageDiv);
          });

          chatMessages.scrollTop = chatMessages.scrollHeight;
        }
      };
      xhr.send();
    }

    function markMessagesAsRead(houseId, customerId, ownerId) {
      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'markMessagesAsRead.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onload = function() {
        if (xhr.status === 200) {
          // Optionally, you can refresh the unread count or do something else after marking messages as read
          console.log('Messages marked as read');
        }
      };
      xhr.send('house_id=' + houseId + '&customer_id=' + customerId + '&owner_id=' + ownerId);
    }

    function replyMessage(houseId, senderId, receiverId, senderType, receiverType) {
      var message = document.getElementById('chatInput').value;
      if (message.trim() === '') return;

      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'replyMessage.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onload = function() {
        if (xhr.status === 200) {
          loadChatMessages(houseId, senderId, receiverId); // Reload chat after sending message
        }
      };
      xhr.send('house_id=' + houseId + '&sender_id=' + senderId + '&receiver_id=' + receiverId + '&sender_type=' + senderType + '&receiver_type=' + receiverType + '&message=' + encodeURIComponent(message));

      document.getElementById('chatInput').value = ''; // Clear the input field
    }
  </script>

</body>

</html>