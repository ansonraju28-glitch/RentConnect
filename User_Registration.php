<?php
    session_start();
    include('connection.php');

    $customerName=$contactno=$email=$password=$confirmpass="";

    if (isset($_POST["submit"])){

        $customerName=$_POST['name'];
        $email=$_POST['email'];
        $contactno=$_POST['contactno'];
        $password=$_POST['password'];
        $adhaar=$_FILES['adhr']['name'];
        $user='customer';

        $sql="SELECT * FROM user_tbl WHERE Email='$email'";

        $result=mysqli_query($conn,$sql);
    
        if(mysqli_num_rows($result)>0){
    
            echo '<script>alert("User with this email already exists. Please choose a different email.");</script>';
        }
        else{
            move_uploaded_file($_FILES['adhr']['tmp_name'],'uploads/'.$adhaar);
            $sql="INSERT INTO user_tbl(Name,Email,Contact,Adhaar)VALUES('$customerName','$email','$contactno','$adhaar')";
            if(mysqli_query($conn,$sql)){
    
                $sql="INSERT INTO login_tbl(Email,Password,usertype) VALUES ('$email','$password','$user')";
                mysqli_query($conn, $sql);
                $_SESSION['email']=$email;
                $_SESSION['customerName']=$customerName;
                 include('email.php');
                ?>
                <script type="text/javascript" src="swal/jquery.min.js"></script>
                <script type="text/javascript" src="swal/bootstrap.min.js"></script>
                <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                            // SweetAlert initialization code goes here
                            Swal.fire({
                                icon: 'success',
                                text: 'Successfully Registered',
                                didClose: () => {
                                    window.location.replace('User_Registration.php');
                                }
                            });
                        });
                </script>
                <?php
                    exit();
            }
            else{
                echo "Error: " . $sql . "<br>" . mysqli_error($conn);
            }
        }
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
          <span class="breadcrumb"><a href="#">Home</a>  /  Register</span>
          <h3>REGISTER</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-page section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <h2>REGISTER HERE</h2>
          <form id="contact-form" action="" method="POST" enctype="multipart/form-data"  class="sign-in-form">
            <div class="row">
              <div class="col-lg-12">
                <fieldset>
                  <label for="name">Full Name</label>
                  <input type="text" name="name" id="name" placeholder="Enter Your Name" autocomplete="on" required>
                  <div class="help-block with-errors"><span id="nameError" class="error"></span></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="email">Email Address</label>
                  <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Enter Your E-mail" required="">
                  <div class="help-block with-errors"><span id="emailError" class="error"></span></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="contactno">Contact no</label>
                  <input type="number" name="contactno" id="contactno" placeholder="Enter Your Contact Number" autocomplete="on" >
                  <div class="help-block with-errors"><span id="contactnoError" class="error"></span></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="adhr">Aadhaar</label>
                  <input type="file" name="adhr" id="adhr" placeholder="choose file"  required>
                  <div class="help-block with-errors"></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="password">Password</label>
                  <input type="password" name="password" id="password" placeholder="Enter Your Password" autocomplete="on" required="">
                  <div class="help-block with-errors"></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="confirmpassword">Confirmpassword</label>
                  <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Re-Enter Password" autocomplete="on" required="">
                  <div class="help-block with-errors"><span id="confirmpasswordError" class="error"></span></div>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <input type="submit" name="submit" id="submit" placeholder="Sign-In"></input>
                </fieldset>
              </div>
            </div>
          </form>
        </div>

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

  </body>
  
</html>