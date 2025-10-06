<?php
session_start();
include 'connection.php';


$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM user_tbl WHERE user_id='$user_id'";
$result = mysqli_query($conn, $sql);
$customer = mysqli_fetch_assoc($result);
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
  <script type="text/javascript" src="swal/jquery.min.js"></script>
  <script type="text/javascript" src="swal/bootstrap.min.js"></script>
  <script type="text/javascript" src="swal/sweetalert2@11.js"></script>

  <link rel="stylesheet" href="mainstyle/assets/css/fontawesome.css">
  <link rel="stylesheet" href="mainstyle/assets/css/templatemo-villa-agency.css">
  <link rel="stylesheet" href="mainstyle/assets/css/owl.css">
  <link rel="stylesheet" href="mainstyle/assets/css/animate.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!--

TemplateMo 591 villa agency

https://templatemo.com/tm-591-villa-agency

-->

  <style>
    .btn-group .btn.active {
      background-color: #3b5d50;
      color: #fff;
    }

    .btn-group {
      display: flex;
      /* Ensures buttons are in a row */
    }

    .btn-group .btn {
      background-color: white;
      color: #3b5d50;

      padding: 0.5rem 0;
      /* Reduces the height of the buttons */
      font-size: 0.875rem;
      /* Adjust font size if needed */

      border: 1px solid #3b5d50;
      /* Adds border to match the button style */
      text-align: center;
      /* Centers text */
    }

    .error {
      color: red;
    }

    .btn-danger {
      color: #fff;
      background-color: #dc3545;
      border-color: #dc3545;
    }

    .btn-danger:hover {
      color: #fff;
      background-color: #dc3545;
      border-color: #dc3545;
    }

    button {
      background-color: #e4e219;
      color: black;
      border: none;
      padding: 10px 15px;
      font-size: 0.5rem;
      cursor: pointer;
      border-radius: 5px;
      transition: background-color 0.3s;
    }

    button.leave-review {
      background-color: black;
      /* Black background for leave review button */
      color: white;
      /* White text for contrast */
    }

    button:disabled {
      background-color: #777;
      color: white;
      cursor: not-allowed;
    }


    button.leave-review:hover {
      background-color: #444;
      /* Darker shade for black button on hover */
    }

    button:disabled:hover {
      background-color: #777;
      /* Keep the disabled color on hover */
    }

    /* Style for the order summary box */
    .order-summary-box {
      border: 1px solid #ccc;
      /* Add a border around the box */
      padding: 20px;
      /* Add some padding inside the box */
      margin: 20px 0;
      /* Add some space above and below the box */
      background-color: #f9f9f9;
      /* Optional background color */
    }

    /* Container for the order details table */
    .order-details-container {
      display: flex;
      justify-content: flex-end;
      /* Align the table to the right */
      margin-top: 20px;
    }

    table {
      width: 100%;
      /* Set the width of the table */
      border-collapse: collapse;
      /* Collapse table borders */
    }

    th,
    td {
      text-align: left;
      /* Align text to the left */
      padding: 10px;
      /* Add padding for table cells */
    }

    th {
      background-color: #f2f2f2;
      /* Light grey background for headers */
    }
  </style>
</head>

<body>
  <?php
  /*if (isset($_SESSION['user_id'])) {
        include('headers\user_header.php');
    } else {
        include('headers\main_header.php');
    }*/
  ?>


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
                width="190" />
            </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Menu Start ***** -->
            <ul class="nav">
              <li><a href="User_Home.php">Home</a></li>
              <li><a href="User_View.php">Properties</a></li>
              <li><a href="user_account.php" class="active">My Account</a></li>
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

  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Home</a> / My Account</span>
          <h3>My Account</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-page section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="section-heading">

            <div class="why-choose-section">
              <div class="container">
                <div class="row justify-content-between">
                  <div class="col-lg-12">
                    <!-- Toggle Button -->
                    <div class="btn-group" role="group" aria-label="My Orders">
                      <button type="button" class="btn active" id="profileToggle">Profile</button>
                      <button type="button" class="btn" id="passwordToggle">Change Password</button>
                    </div>

                    <!-- Edit Profile Form -->
                    <div id="profileForm" class="registration-form mt-4">
                      <form id="editProfileForm" method="POST">
                        <div class="mb-3">
                          <label for="Name" class="form-label">Name</label>
                          <input type="text" class="form-control" id="Name" name="Name" value="<?php echo $customer['Name']; ?>" required>
                        </div>
                        <div class="mb-3">
                          <label for="Contact" class="form-label">Contact Number</label>
                          <input type="text" class="form-control" id="Contact" name="Contact" value="<?php echo $customer['Contact']; ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                        <input type="hidden" name="user_id" value="<?php echo $customer['user_id']; ?>">
                      </form>
                    </div>

                    <!-- Change Password Form -->
                    <div id="passwordForm" class="registration-form mt-4 d-none">
                      <form id="changePasswordForm" method="POST" action="changepassword.php">
                        <div class="mb-3">
                          <label for="currentPassword" class="form-label">Current Password</label>
                          <input type="password" class="form-control" id="currentPassword" name="currentPassword" required>
                        </div>
                        <div class="mb-3">
                          <label for="newPassword" class="form-label">New Password</label>
                          <input type="password" class="form-control" id="newPassword" name="newPassword" required>
                        </div>
                        <div class="mb-3">
                          <label for="confirmPassword" class="form-label">Confirm Password</label>
                          <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Change Password</button>
                        <input type="hidden" name="userid" value="<?php echo $customer['user_id']; ?>">
                      </form>
                    </div>
                  </div>




                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <div class="container">

      <div class="border-top copyright">
        <div class="row pt-4">
          <div class="col-lg-6">
            <p class="mb-2 text-center text-lg-start"></p>
          </div>

          </div>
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
    document.addEventListener('DOMContentLoaded', function() {
      const profileToggle = document.getElementById('profileToggle');
      const passwordToggle = document.getElementById('passwordToggle');
      const profileForm = document.getElementById('profileForm');
      const passwordForm = document.getElementById('passwordForm');

      profileToggle.addEventListener('click', function() {
        profileToggle.classList.add('active');
        passwordToggle.classList.remove('active');
        profileForm.classList.remove('d-none');
        passwordForm.classList.add('d-none');
      });

      passwordToggle.addEventListener('click', function() {
        passwordToggle.classList.add('active');
        profileToggle.classList.remove('active');
        passwordForm.classList.remove('d-none');
        profileForm.classList.add('d-none');
      });
    });
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const profileForm = document.getElementById('editProfileForm');
      const nameInput = document.getElementById('Name');
      const contactInput = document.getElementById('Contact');

      profileForm.addEventListener('submit', function(e) {
        e.preventDefault();

        // Validate name (letters and spaces only)
        const name = nameInput.value.trim();
        const nameRegex = /^[A-Za-z\s]+$/;
        if (!nameRegex.test(name)) {
          swal({
            title: "Invalid Name",
            text: "Name should contain only letters and spaces.",
            icon: "warning",
            button: "OK",
          });
          return;
        }

        // Validate contact number (10-digit number only)
        const contact = contactInput.value.trim();
        const contactRegex = /^\d{10}$/;
        if (!contactRegex.test(contact)) {
          swal({
            title: "Invalid Contact Number",
            text: "Contact number should be exactly 10 digits.",
            icon: "warning",
            button: "OK",
          });
          return;
        }

        // If validation passes, submit the form via AJAX
       const formData = new FormData(profileForm);

        fetch('update_profile.php', {
            method: 'POST',
            body: formData
          })
          .then(response => response.json())
          .then(data => {
            if (data.status === 'success') {
              swal({
                title: "Success!",
                text: data.message,
                icon: "success",
                button: "OK",
              });
            } else {
              swal({
                title: "Error!",
                text: data.message,
                icon: "error",
                button: "OK",
              });
            }
          })
          .catch(error => {
            swal({
              title: "Error!",
              text: "Something went wrong. Please try again.",
              icon: "error",
              button: "OK",
            });
            console.error('Error:', error);
          });
      });
    });
  </script>

</body>

</html>