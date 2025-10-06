<?php
          include('connection.php');

          ?>


<!DOCTYPE html>
<html lang="en">

<head>

<meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="adminstyle/img/kaiadmin/tenantologo.jpg"
      type="image/x-icon"
    />

    <title>Tenanto Agency</title>

    <!-- Bootstrap core CSS -->
    <link href="mainstyle/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="mainstyle/assets/css/fontawesome.css">
    <link rel="stylesheet" href="mainstyle/assets/css/templatemo-villa-agency.css">
    <link rel="stylesheet" href="mainstyle/assets/css/owl.css">
    <link rel="stylesheet" href="mainstyle/assets/css/animate.css">
  <!--

TemplateMo 591 villa agency

https://templatemo.com/tm-591-villa-agency

-->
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

  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Home</a> / Properties</span>
          <h3>Properties</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="section properties">
    <div class="container">

      <div class="row properties-box">
        <ul
          id="basic-datatables"
          class="display table table-striped table-hover">
          <?php
          $count = 0;
          $sql = "select * from property_tbl ";
          $result = mysqli_query($conn, $sql);
          while ($row = mysqli_fetch_array($result)) {
            $hid = $row['Houseid'];
            $sqll = "select * from gallery_tbl where Houseid='$hid' LIMIT 1";
            $results = mysqli_query($conn, $sqll);
            $rows = mysqli_fetch_array($results);
          ?>
            <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items col-md-6 ">
              <div class="item">
                <li><a href="User_Viewdetails.php?Houseid=<?php echo $row['Houseid'];?>"><img src="uploads/<?php echo htmlspecialchars($rows['image']); ?>" style="width: 300px;height: 300px;" ></a></li>
                <li><?php echo $row['Housename']; ?>,<?php echo $row['Place']; ?><span style="margin-left: 30px;">₹<?php echo $row['Amount']; ?></span></li>
                <li><img src="mainstyle/assets/images/map_icon.jpg" alt="" style="max-width: 30px; padding: 0px;"><?php echo $row['Place'];?>,<?php echo $row['District']; ?>,<?php echo $row['State']; ?></li>
                <li>
</li>
                <form method="POST" action="User_Viewdetails.php?Houseid=<?php echo $row['Houseid'];?>" style="display: flex; gap: 10px;">
                  <li>
                    <div class="main-button"> <input type="hidden" value="<?php  echo $row['Houseid']; ?>" name="Houseid">
                      <input type="submit" name="views" value="Enquire now" class="btn btn-danger">

                    </div>
                  </li>
                </form>
              </div>
            </div>
          <?php } ?>
        </ul>

    </div>
  </div>

  <footer>
    <div class="container">
      <div class="col-lg-12">
        <p>

          <a rel="nofollow" href="https://templatemo.com" target="_blank"></a></p>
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
        $(document).ready(function() {
            const swiper = new Swiper('.swiper-container', {
                autoplay: {
                    delay: 2500,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                loop: true // Enable looping of slides
            });

            $(".owl-carousel").owlCarousel({
                items: 1,
                loop: true,
                autoplay: true,
                autoplayTimeout: 3000, // Adjust time between slides (in milliseconds)
                autoplayHoverPause: true
            });
        });
    </script>


</body>

</html>