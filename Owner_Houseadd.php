<?php
    include('connection.php');
    session_start();

    $Housename=$Place=$District=$State=$Image=$ImageP=$Rent=$Dis=$roomn=$bathn=$email="";

    if (isset($_POST["submit"])){

        $Housename=$_POST['name'];
        $Place=$_POST['email'];
        $District=$_POST['contactno'];
        $State=$_POST['adhr1'];
        $Image=$_FILES['adhr']['name'];
        $ImageP=$_FILES['ad']['name'];
        $Rent=$_POST['rent'];
        $Dis=$_POST['dis'];
        $email=$_SESSION['Ownerid'];
        $roomn=$_POST['rn'];
        $bathn=$_POST['bn'];
        /*$sq = "SELECT * FROM owner_tbl WHERE Email='$email'";
        $results = mysqli_query($conn, $sq);
        if ($results) {
          $rows = mysqli_fetch_array($results);
          if ($rows) {
          $oid=$rows["ownerid"];
          }
        }*/
        move_uploaded_file($_FILES['adhr']['tmp_name'],'uploads/'.$Image);
        move_uploaded_file($_FILES['ad']['tmp_name'],'uploads/'.$ImageP);
            $sql="INSERT INTO property_tbl(Housename,Place,District,State,image,Amount,Description,ownerid)VALUES('$Housename','$Place','$District','$State','$ImageP','$Rent','$Dis','$email')";
            if(mysqli_query($conn, $sql)) {
              $houseid=mysqli_insert_id($conn);
              $sql="INSERT INTO gallery_tbl(Houseid,image)VALUES('$houseid','$Image')";
              if(mysqli_query($conn, $sql)){
           // $showAlert = true; // Set flag to true on success
        }
    } /*else {
        $message2 = "Some error occurred!!";
       echo "<script>alert('$message2');</script>";
    }*/

   }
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
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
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
                      <li><a href="Owner_housegallery.php">Added Properties</a></li>
                      <li><a href="Owner_Houseadd.php" class="active">Add property</a></li>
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
          <span class="breadcrumb"><a href="#">Owner</a>  /  ADD PROPERTIES</span>
          <h3>Add Houses</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-page section">
    <div class="container">
      <div class="row">

        <div class="col-lg-6">
          <h2>Add Houses</h2>
          <form  id="contact-form" action="" method="POST" enctype="multipart/form-data">
            <div class="row">
              <div class="col-lg-12">
                <fieldset>
                  <label for="name">House Name</label>
                  <input type="text" name="name" id="name" placeholder="Enter Your House Name" autocomplete="on" required="">
                  <div class="help-block with-errors"><span id="nameError" class="error"></span></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                    <label for="email">Place</label>
                    <input type="text" name="email" id="email"  placeholder="Enter Your Place" required="">
                <div class="help-block with-errors"><span id="emailError" class="error"></span></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="contactno">District</label>
                  <input type="text" name="contactno" id="contactno" placeholder="Enter Your District" autocomplete="on" >
                  <div class="help-block with-errors"><span id="contactnoError" class="error"></span></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="adhr1">State</label>
                  <input type="text" name="adhr1" id="adhr1" placeholder="Enter Your State"  required="">
                  <div class="help-block with-errors"></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="adhr">Image</label>
                  <input type="file" name="adhr" id="adhr" placeholder="Upload Your House Image" autocomplete="on" required="">
                  <div class="help-block with-errors"></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="ad">Proof</label>
                  <input type="file" name="ad" id="ad" placeholder="Upload Your Revenue E-Payment" autocomplete="on" required="">
                  <div class="help-block with-errors"></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="rent">Rent Amount</label>
                  <input type="number" name="rent" id="rent" placeholder="Enter Your Rent Amount per Month" autocomplete="on" required="">
                  <div class="help-block with-errors"><span id="confirmpasswordError" class="error"></span></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="dis">Discription</label>
                  <input type="text" name="dis" id="dis" placeholder="Discription" autocomplete="on" required="">
                  <div class="help-block with-errors"><span id="confirmpasswordError" class="error"></span></div>
                </fieldset>
              </div>
              <div class="col-lg-12" >
                <fieldset >
                  <button type="submit" name="submit" id="submit" >Add</button>
                </fieldset>
              </div>

            </div>
          </form>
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