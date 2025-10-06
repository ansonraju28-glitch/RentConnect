<?php
    session_start();
    include('connection.php');

    if (isset($_POST["submit"])) {

        $email = $_POST['email'];
        $password = $_POST['password'];

        // Protect against SQL injection
        $email = mysqli_real_escape_string($conn, $email);
        $password = mysqli_real_escape_string($conn, $password);

        // Verify the connection
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        } else {
            echo "Connected successfully<br>";
        }

        $sql = "SELECT * FROM login_tbl WHERE Email='$email' AND Password='$password'";
        $sq = "SELECT * FROM owner_tbl WHERE Email='$email'";
        $result = mysqli_query($conn, $sql);
        $results = mysqli_query($conn, $sq);
        if ($result) {
            $row = mysqli_fetch_array($result);
            if ($row) {
                if ($row["usertype"] == "Admin") {
                    $_SESSION['username'] = $email;
                    $_SESSION['name']='Admin';
                    header("location:Admin_Home.php");
                    exit();
                } elseif ($row["usertype"] == "customer") {
                    $_SESSION['username'] = $email;
                    $_SESSION['name']='Customer';
                    $sql="SELECT * FROM user_tbl WHERE Email='$email'";
                    $result=mysqli_query($conn,$sql);
                    If($result){
                        $row=mysqli_fetch_array($result);
                        $_SESSION['CustomerName']=$row["Name"];
                        $_SESSION['user_id']=$row['user_id'];
                    }
                    header("location:User_Home.php");
                    exit();
                } elseif ($row["usertype"] == "owner") {
                    $_SESSION['username'] = $email;
                    $_SESSION['name']='Owner';
                    $sql="SELECT * FROM owner_tbl WHERE Email='$email'";
                    $result=mysqli_query($conn,$sql);
                    If($result){
                        $row=mysqli_fetch_array($result);
                        $_SESSION['OwnerName']=$row["Name"];
                        $_SESSION['Ownerid']=$row["ownerid"];
                    if ($results) {
                        $rows = mysqli_fetch_array($results);
                        if ($rows) {
                    if ($rows["Status"] == "Approved") {
                    header("location:Owner_Home.php");
                    exit();
                    }else {
                      $_SESSION['loginMessage'] = "Invalid username or password";
                      header("location:login.php");
                      exit();
                  }}else {
                        $_SESSION['loginMessage'] = "Invalid username or password";
                        header("location:login.php");
                        exit();
                    }}}
                    exit();
                }else {
                    $_SESSION['loginMessage'] = "Invalid username or password";
                    header("location:login.php");
                    exit();
                }
            } else {
                echo "No user found<br>";
                $_SESSION['loginMessage'] = "Invalid username or password";
                header("location:login.php");
                exit();
            }
        } else {
            echo "Error: " . mysqli_error($conn) . "<br>";
        }
    } else {
       // echo "Post failed<br>";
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
                      <li><a href="index.php">Home</a></li>
                      <li><a href="User_Registration.php" class="active">Login</a></li>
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
          <span class="breadcrumb"><a href="#">Home</a>  /  Login</span>
          <h3>LOGIN</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-page section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <h2>LOGIN</h2>
          <form  id="contact-form" action="" method="POST" enctype="multipart/form-data" class="sign-in-form">
            <div class="row">
            <div id="alert-message" class="alert-message error"></div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="email">Email Address</label>
                  <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Enter Your E-mail" required="">
                <div class="help-block with-errors"><span id="emailError"></span></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="password">Password</label>
                  <input type="password" name="password" id="password" placeholder="Enter Your Password"  required="">
                    <div class="help-block with-errors"></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <input type="submit" name="submit" id="submit" placeholder="Login"></input>
                </fieldset>
              </div>
              </div>
          </form>
          <h6>Don't have an account Register ?<a href="Registration.php" class="lo">Register here</a></h6>
        </div>

    <!--End Cart -->
        <div class="col-lg-12">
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
  <script src="mainstyle/assets/js/validation.js"></script>
  <script src="mainstyle/vendor/jquery/jquery.min.js"></script>
  <script src="mainstyle/vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="mainstyle/assets/js/isotope.min.js"></script>
  <script src="mainstyle/assets/js/owl-carousel.js"></script>
  <script src="mainstyle/assets/js/counter.js"></script>
  <script src="mainstyle/assets/js/custom.js"></script>
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    <?php if (isset($_SESSION['loginMessage'])): ?>
      var alertMessage = document.getElementById('alert-message');
      alertMessage.textContent = "<?php echo $_SESSION['loginMessage']; ?>";
      alertMessage.style.display = 'block';
      <?php unset($_SESSION['loginMessage']); ?>
    <?php endif; ?>
  });
</script>
  </body>
</html>