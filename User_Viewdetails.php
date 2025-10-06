<?php
          session_start();
          include('connection.php');
          $customer_id=$_SESSION['user_id'];
          $house_id = $_GET['Houseid'];
          
          $sql = "SELECT * FROM tbl_booking WHERE customer_id = '$customer_id' AND house_id = '$house_id' AND status = 'paid'";
          $result = mysqli_query($conn, $sql);
          if (mysqli_num_rows($result) > 0) {
              // User has already booked the house and the payment is confirmed
              $booking = mysqli_fetch_assoc($result);
              $has_booking = true;  // Flag indicating the user has booked
          } else {
              $has_booking = false;  // No booking or payment not completed
          }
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
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <!--

TemplateMo 591 villa agency

https://templatemo.com/tm-591-villa-agency

-->
<style>

.star-rating input {
    display: none;
}

.star-rating label {
    font-size: 30px;
    color: gray;
    cursor: pointer;
}

.star-rating input:checked ~ label {
    color: gold;
}

.star-rating label:hover,
.star-rating label:hover ~ label {
    color: gold;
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
              <li><a href="User_Home.php">Home</a></li>
              <li><a href="User_View.php" class="active">Properties</a></li>
              <li><a href="user_account.php">My account</a></li>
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



  <div class="single-property" style="margin-bottom: 100px;">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
          <?php
          if ($_GET['Houseid']) {
          $house_id = $_GET['Houseid'];
          $sql = "SELECT * FROM tbl_booking WHERE customer_id = '$customer_id' AND house_id = '$house_id' AND status = 'paid'";
          $result = mysqli_query($conn, $sql);
            $count = 0;
            $sql = "select * from property_tbl where Houseid='$house_id' ";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_array($result)) {
              $sqll = "select * from gallery_tbl where Houseid='$house_id' ";
              $results = mysqli_query($conn, $sqll);
              $rows = mysqli_fetch_array($results);
              $owner_id=$row['ownerid'];
          ?>
              <div class="main-image">
                <div class="featured section">
                  <div class="container">
                    <div class="row">
                      <div class="col-lg-6 col-md-6">
                        <!-- Image on the left -->
                        <div class="item">
                          <img src="uploads/<?php echo htmlspecialchars($rows['image']); ?>"
                            style="width: 100%; height: auto; border-radius: 10px;">
                        </div>
                      </div>

                      <div class="col-lg-6 col-md-6">
                        <!-- Details card on the right -->
                        <div class="details-card" style="padding: 20px; border: 1px solid #ccc; border-radius: 10px; background-color: #f9f9f9; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                          <h3><?php echo $row['Housename']; ?></h3>
                          <p><strong>Price:</strong> $<?php echo $row['Amount']; ?>/Month</p>
                          <p><strong>Location:</strong> <?php echo $row['Place']; ?>, <?php echo $row['District']; ?>, <?php echo $row['State']; ?></p>
                          <p><strong>Description:</strong> <?php echo $row['Description']; ?></p>
                          <button type="button" class="btn btn-danger" onclick="openChatBox(<?php echo $house_id; ?>, <?php echo $customer_id; ?>, <?php echo $owner_id; ?>)">
                            Open Chat
                          </button>
                         <!-- Book Now Button --><?php if ($has_booking): ?>
    <!-- If the user has already booked, show the Leave Review button -->
    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#leaveReviewModal">
        Leave Review
    </button>
<?php else: ?>
    <!-- If the user hasn't booked, show the Book Now button -->
    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#bookingModal">
        Book Now
    </button>
<?php endif; ?>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">Confirm Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><strong>Price:</strong> $<span id="priceDisplay"></span>/Month</p>
                <div id="qrcode"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="confirmPaymentBtn">Confirm Payment</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal for leaving a review -->
<div class="modal fade" id="leaveReviewModal" tabindex="-1" aria-labelledby="leaveReviewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="leaveReviewModalLabel">Leave a Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="leaveReviewForm" method="POST">
                    <div class="mb-3">
                        <label for="reviewText" class="form-label">Your Review</label>
                        <textarea class="form-control" id="reviewText" name="reviewText" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5"><label for="star5" title="5 stars">☆</label>
                            <input type="radio" id="star4" name="rating" value="4"><label for="star4" title="4 stars">☆</label>
                            <input type="radio" id="star3" name="rating" value="3"><label for="star3" title="3 stars">☆</label>
                            <input type="radio" id="star2" name="rating" value="2"><label for="star2" title="2 stars">☆</label>
                            <input type="radio" id="star1" name="rating" value="1"><label for="star1" title="1 star">☆</label>
                        </div>
                    </div>
                    <input type="hidden" name="house_id" value="<?php echo $house_id; ?>"> <!-- Pass the booking_id -->
                    <input type="hidden" name="userid" value="<?php echo $customer_id; ?>">
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Include QRCode.js -->
<script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>

                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php
            }
          } elseif ($_POST['Houseid']) {
            $house_id = isset($_POST['Houseid']) ? $_POST['Houseid'] : '';
            $sql = "SELECT * FROM tbl_booking WHERE customer_id = '$customer_id' AND house_id = '$house_id' AND status = 'paid'";
          $result = mysqli_query($conn, $sql);
            $count = 0;
            $sql = "select * from property_tbl where Houseid='$house_id' ";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_array($result)) {
              $sqll = "select * from gallery_tbl where Houseid='$house_id' ";
              $results = mysqli_query($conn, $sqll);
              $rows = mysqli_fetch_array($results);
            ?>
              <div class="main-image">
                <div class="featured section">
                  <div class="container">
                    <div class="row">
                      <div class="col-lg-6 col-md-6">
                        <!-- Image on the left -->
                        <div class="item">
                          <img src="uploads/<?php echo htmlspecialchars($rows['image']); ?>"
                            style="width: 100%; height: auto; border-radius: 10px;">
                        </div>
                      </div>

                      <div class="col-lg-6 col-md-6">
                        <!-- Details card on the right -->
                        <div class="details-card" style="padding: 20px; border: 1px solid #ccc; border-radius: 10px; background-color: #f9f9f9; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                          <h3><?php echo $row['Housename']; ?></h3>
                          <p><strong>Price:</strong> $<?php echo $row['Amount']; ?>/Month</p>
                          <p><strong>Location:</strong> <?php echo $row['Place']; ?>, <?php echo $row['District']; ?>, <?php echo $row['State']; ?></p>
                          <p><strong>Description:</strong> <?php echo $row['Description']; ?></p>

                          <button type="button"  class="btn btn-danger" onclick="openChatBox(<?php echo $house_id; ?>, <?php echo $customer_id; ?>, <?php echo $owner_id; ?>)">
                            Open Chat
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          <?php
            }
          }
          ?>
        </div>
      </div>
    </div>

  </div>

  <!-- Hidden Chat Box -->
  <div id="chatBox" style="display: none; position: fixed; bottom: 20px; right: 20px; width: 350px; height: 450px; border: none; background-color: #fff; border-radius: 15px; box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1); padding: 10px; z-index: 1000; transition: all 0.3s ease-in-out;">
    <div id="chatHeader" style="background-color: #4CAF50; color: white; padding: 15px; text-align: center; font-weight: bold; border-radius: 10px 10px 0 0;">
      Chat with Owner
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

  <footer class="footer-no-gap">
    <div class="container">
      <div class="col-lg-12">
        <p><a rel="nofollow" href="https://templatemo.com" target="_blank"></a></p>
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
  <script src="https://cdn.jsdelivr.net/npm/swiper@7/swiper-bundle.min.js"></script>
  <script>
    function openChatBox(houseId, customerId, ownerId) {
      document.getElementById('chatBox').style.display = 'block';

      // Set the senderType and receiverType based on who is opening the chat
      var senderType = 'customer'; // or 'owner', depending on who is opening the chat
      var receiverType = senderType === 'customer' ? 'owner' : 'customer';

      // Load chat messages from the database
      loadChatMessages(houseId, customerId, ownerId);

      // Set up the send button with the necessary parameters for message sending
      var sendButton = document.getElementById('sendButton');
      sendButton.setAttribute('onclick', `sendMessage(${houseId}, ${customerId}, ${ownerId}, '${senderType}', '${receiverType}')`);
    }
    document.getElementById('leaveReviewForm').addEventListener('submit', function(event) {
    event.preventDefault();

    const reviewText = document.getElementById('reviewText').value;
    const rating = document.querySelector('input[name="rating"]:checked').value;
    const bookingId = document.querySelector('input[name="house_id"]').value;
    const boo = document.querySelector('input[name="userid"]').value;

    // Make an AJAX request to save the review
    const formData = new FormData();
    formData.append('reviewText', reviewText);
    formData.append('rating', rating);
    formData.append('house_id', bookingId);
    formData.append('userid', boo);

    fetch('submit_review.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Success', 'Your review has been submitted!', 'success');
            $('#leaveReviewModal').modal('hide');
        } else {
            Swal.fire('Error', 'There was a problem submitting your review. Please try again.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'Something went wrong. Please try again later.', 'error');
    });
});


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
            messageBubble.style.marginLeft = msg.sender_id === customerId ? 'auto' : '0';
            messageBubble.style.backgroundColor = msg.sender_id === customerId ? '#c8e6c9' : '#e0f7fa';
            messageBubble.style.fontSize = '14px';
            messageBubble.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.1)';
            messageBubble.textContent = 'You' /*msg.sender_name*/ + ': ' + msg.message;

            messageDiv.appendChild(messageBubble);
            chatMessages.appendChild(messageDiv);
          });

          chatMessages.scrollTop = chatMessages.scrollHeight;
        }
      };
      xhr.send();
    }
    document.addEventListener('DOMContentLoaded', function () {
    const bookNowBtn = document.querySelector('.btn-warning');
    const confirmPaymentBtn = document.getElementById('confirmPaymentBtn');
    const priceDisplay = document.getElementById('priceDisplay');
    const qrcodeContainer = document.getElementById('qrcode');
    let houseId, customerId, paymentAmount;

    // When the Book Now button is clicked, set the price and house ID
    bookNowBtn.addEventListener('click', function (event) {
        paymentAmount = event.target.getAttribute('data-price');
        houseId = event.target.getAttribute('data-house-id');
        customerId = <?php echo $_SESSION['User_id']; ?>; // Assuming the customer ID is in session

        // Set the price in the modal
        priceDisplay.textContent = paymentAmount;

        // Generate QR code
        const qrCode = new QRCode(qrcodeContainer, {
            text: `Payment Amount: $${paymentAmount}`,
            width: 128,
            height: 128,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    });

    // When the Confirm Payment button is clicked, save the booking details
    confirmPaymentBtn.addEventListener('click', function () {
        const bookingData = new FormData();
        bookingData.append('house_id', houseId);
        bookingData.append('customer_id', customerId);
        bookingData.append('payment_amount', paymentAmount);
        bookingData.append('status', 'pending');
        bookingData.append('date', new Date().toISOString().slice(0, 10)); // Get current date

        // Send the booking data via AJAX to PHP
        fetch('save_booking.php', {
            method: 'POST',
            body: bookingData
        })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('Booking confirmed! Payment is pending.');
                    window.location.reload(); // Reload the page to reflect changes
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error: Something went wrong.');
                console.error('Error:', error);
            });
    });
});

    // Function to send a new message
    function sendMessage(houseId, senderId, receiverId, senderType, receiverType) {
      var message = document.getElementById('chatInput').value;
      if (message.trim() === '') return;

      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'sendMessage.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onload = function() {
        if (xhr.status === 200) {
          loadChatMessages(houseId, senderId, receiverId); // Reload chat after sending message
        }
      };
      xhr.send('house_id=' + houseId + '&sender_id=' + senderId + '&receiver_id=' + receiverId + '&sender_type=' + senderType + '&receiver_type=' + receiverType + '&message=' + encodeURIComponent(message));

      document.getElementById('chatInput').value = ''; // Clear the input field
    }
    function closeChatBox() {
  document.getElementById('chatBox').style.display = 'none';
}
  </script>

</body>

</html>