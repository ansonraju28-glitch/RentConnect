<?php 
session_start();
include('connection.php');

// Check if the product ID is set
$house_id = isset($_POST['Houseid']) ? $_POST['Houseid'] : '';


// Fetch existing images for the product
$sql = "SELECT * FROM gallery_tbl WHERE Houseid = '$house_id'";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query failed: " .mysqli_error($conn));
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['new_image'])) {
    
    $image = $_FILES['new_image'];
    $imageName = basename($image['name']);
    $targetPath = "uploads/".$imageName;
    $house_id=$_POST['house_id'];
    // Move the uploaded file to the target directory
    if (move_uploaded_file($image['tmp_name'], $targetPath)) {
        // Insert the new image into the database
        $insertSql = "INSERT INTO gallery_tbl (Houseid, image) VALUES ('$house_id', '$imageName')";
        if (mysqli_query($conn, $insertSql)) {
            $sql = "SELECT * FROM gallery_tbl WHERE Houseid = '$house_id'";
            $result = mysqli_query($conn, $sql);
            
        } else {
            echo "Error inserting image: " . mysqli_error($conn);
        }
    } else {
        echo "File upload failed.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

  <head>
  <style>
        /* Gallery Container */
.gallery {
    display: flex;
    flex-wrap: wrap;
    gap: 15px; /* Space between images */
    justify-content: center; /* Center images horizontally */
    margin-top: 20px;
}

/* Gallery Item */
.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Image Styling */
.gallery-item img {
    width: 100%;
    height: auto;
    display: block;
    border-radius: 8px;
}

/* Hover Effect */
.gallery-item:hover {
    transform: scale(1.05); /* Slight zoom effect */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Subtle shadow */
}

/* Responsive Design */
@media (max-width: 768px) {
    .gallery {
        flex-direction: column;
        align-items: center;
    }
}

    </style>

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
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End *****-->
  <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="Owner_housegallery.php"><img src="mainstyle/assets/images/left-icon.png" alt=""></a><h2> / </h2><h2 class="error"> Update</h2></span>
        </div>
      </div>
    </div>
  <div class="contact-page section">
    <div class="container">
      <div class="row">
            <h2>Update Gallery</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="house_id" value="<?php echo htmlspecialchars($house_id); ?>">
                <div class="form-group">
                    <label for="new_image">Add New Image</label>
                    <input type="file" class="form-control-file" name="new_image" id="new_image" required>
                </div>
                <button type="submit" class="btn btn-primary">Upload</button>
            </form>
            <h3>Existing Images</h3>
            <div class="gallery">
        <?php while ($row = mysqli_fetch_array($result)) { ?>
            <div class="contact-page section" id="image-<?php echo htmlspecialchars($row['imageid']); ?>" style="position: relative; display: inline-block; margin: 10px;">
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="img-thumbnail" style="width: 150px; height: 150px;" alt="Product Image">
                <a href="#" class="delete-image" data-id="<?php echo htmlspecialchars($row['imageid']); ?>" style="position: absolute; bottom: 0; right: 0; color: white; padding: 5px; border-radius: 50%; display: flex; justify-content: center; align-items: center; text-decoration: none;">
                    <i class="fas fa-trash-alt" style="color: red;"></i>
                </a>
            </div>
        <?php } ?>
    </div>


        </div>
      </div>
    </div>

            </div>
        </div>
    </div>
    <!--End Cart-->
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
function applyFilters() {
    // Get the form element
    var form = document.getElementById('filterForm');
    
    // Trigger form submission
    form.submit();

    
}
</script>
<script>
        $(document).ready(function() {
            $('.delete-image').on('click', function(e) {
                e.preventDefault();
                
                var imageId = $(this).data('id');
                
                $.ajax({
                    url: 'delete_image.php',
                    type: 'GET',
                    data: { id: imageId },
                    success: function(response) {
                        // Remove the image from the gallery
                        $('#image-' + imageId).remove();
                        toastr.success('Image deleted successfully.');
                    },
                    error: function(xhr, status, error) {
                        toastr.error('An error occurred while deleting the image.');
                    }
                });
            });
        });
    </script>
  </body>
</html>