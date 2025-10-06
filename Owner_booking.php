<?php
include('connection.php');
$sql = "SELECT * FROM tbl_booking";
$result = $conn->query($sql);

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
</head>

<body>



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
              <li><a href="Owner_housegallery.php" >Added properties</a></li>
              <li><a href="Owner_Houseadd.php">Add property</a></li>
              <li><a href="Owner_booking.php" class="active">Booking</a></li>
            </ul>
            <a class='menu-trigger'>
              <span>Menu</span>
            </a>
            <!-- ***** Menu End ***** -->
          </nav>
        </div>
      </div>
    </div>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
    </style>
  </header>
  <!-- ***** Header Area End ***** -->

  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Owner</a> / Booking</span>
          <h3>BOOKING</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-page section">
    <div class="container">
      <div class="row">
        <table class="table table-bordered">
        <h2>Booking Information</h2>
        <thead>
            <tr>
                <th>Sl.No</th>
                <th>House Name</th>
                <th>Customer NAME</th>
                <th>Date</th>
                <th>Payment Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $count=0;
            // Check if there are any rows returned from the query
            if ($result->num_rows > 0) {
                // Output each row as a table row
                while($row = $result->fetch_assoc()) {
                    $houseid=$row["house_id"];
                    $sq = "SELECT *FROM property_tbl WHERE Houseid='$houseid'";
                    $results = mysqli_query($conn, $sq);
                    $rows = mysqli_fetch_array($results);
                    $userid=$row["customer_id"];
                    $s = "SELECT *FROM user_tbl WHERE user_id='$userid'";
                    $resu = mysqli_query($conn, $s);
                    $ro = mysqli_fetch_array($resu);
                    $count++;
                    echo "<td>" . $count . "</td>";
                    echo "<td>" . $rows["Housename"] . "</td>";
                    echo "<td>" . $ro["Name"] . "</td>";
                    echo "<td>" . $row["date"] . "</td>";
                    echo "<td>" . $row["payment_amount"] . "</td>";
                    echo "<td>" . $row["status"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No bookings available</td></tr>";
            }
            ?>
        </tbody>


        </table>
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
      <div class="col-lg-12">
        <p><a rel="nofollow" href="https://templatemo.com" target="_blank"></a></p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <!--<script src="mainstyle/assets/js/validation.js"></script>-->
  <script src="mainstyle/vendor/jquery/jquery.min.js"></script>
  <script src="mainstyle/vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="mainstyle/assets/js/isotope.min.js"></script>
  <script src="mainstyle/assets/js/owl-carousel.js"></script>
  <script src="mainstyle/assets/js/counter.js"></script>
  <script src="mainstyle/assets/js/custom.js"></script>

</body>

</html>