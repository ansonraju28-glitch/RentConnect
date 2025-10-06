<?php
session_start();
include('Connection.php');
$count = 0;
$id = $_SESSION['Ownerid'];
//$customer_id = $_SESSION['user_id'];
$sql = "SELECT * FROM property_tbl  WHERE ownerid='$id' ";
//$sql="SELECT p.*,g.* FROM property_tbl p JOIN gallery_tbl g ON p.Houseid=g.Houseid  WHERE p.ownerid='$id' ";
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
  <style>
    .p{
    background-color:rgb(216, 196, 38); /* Darker blue on hover */
    transform: scale(1.05);     /* Slightly scale the button on hover */
}
</style>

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
              <li><a href="Owner_housegallery.php" class="active">Added properties</a></li>
              <li><a href="Owner_Houseadd.php">Add property</a></li>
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

  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Owner</a> / ADD PROPERTIES</span>
          <h3>Add Houses</h3>
        </div>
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
              <th scope="col">Image</th>
              <th scope="col">Name</th>
              <th scope="col"></th>
              <th scope="col"></th>
              <th scope="col"></th>
              <th scope="col"></th>
            </tr>
          </thead>
          <tbody>
            <?php
            $count = 0;
            while ($row = mysqli_fetch_array($result)) {
              $gid = $row['Houseid'];
              $sq = "SELECT * FROM gallery_tbl  WHERE Houseid='$gid' order by Houseid LIMIT 1";
              $results = mysqli_query($conn, $sq);
              $rows = mysqli_fetch_array($results);
              $count++; ?>
              <tr data-id="<?php echo htmlspecialchars($row['ownerid']); ?>">
                <th scope="row"><?php echo $count; ?></th>
                <td><img src="uploads/<?php echo htmlspecialchars($rows['image']); ?>" style="width: 50px;height: 50px;"></td>
                <td><?php echo htmlspecialchars($row['Housename']); ?></td>
                <td>
                  <form method="POST" action="Update_gallery.php" style="display: flex; gap: 10px;">
                    <input type="hidden" name="Houseid" value="<?php echo htmlspecialchars($row['Houseid']); ?>">
                    <button type="submit" name="update" class="btn btn-success update-btn">Update Gallery</button>
                  </form>
                </td>
                <td>
                  <button type="button" class="btn btn-danger" onclick="openChatBox(<?php echo $gid; ?>, <?php echo $id; ?>)">
                    Enquiries
                  </button>
                </td>
                <td>
                <form method="GET" action="Owner_Houseedit.php" style="display: flex; gap: 10px;">
    <input type="hidden" name="Houseid" value="<?php echo htmlspecialchars($row['Houseid']); ?>">
    <button type="submit" class="btn btn-primary">Edit</button>
  </form>

                </td>
                <td>
                <form method="GET" action="Owner_review.php" style="display: flex; gap: 10px;">
    <input type="hidden" name="Houseid" value="<?php echo htmlspecialchars($row['Houseid']); ?>">
    <button type="submit" class="btn btn-primary">Reviews</button>
  </form>

                </td>
              </tr>
            <?php } ?>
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

  <script>
  function openChatBox(gid, id) {
  // Build the URL with parameters
  var url = 'Chatbox.php?gid=' + encodeURIComponent(gid) + '&id=' + encodeURIComponent(id);

  // Redirect to Chatbox.php with the parameters
  window.location.href = url;
}

</script>

</body>

</html>