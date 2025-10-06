<?php
session_start();
include('connection.php');

if (isset($_GET['Houseid'])) {
    $houseid = $_GET['Houseid'];
    $sql = "SELECT * FROM property_tbl WHERE Houseid='$houseid'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    // If no property is found, redirect to another page (optional)
    if (!$row) {
        header("Location: Owner_housegallery.php");
        exit();
    }
} else {
    // If no Houseid is passed, redirect to another page (optional)
    header("Location: Owner_housegallery.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport">
  <link rel="icon" href="adminstyle/img/kaiadmin/tenantologo.jpg" type="image/x-icon">
  <title>Tenanto Agency</title>
  <link href="mainstyle/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="mainstyle/assets/css/fontawesome.css">
  <link rel="stylesheet" href="mainstyle/assets/css/templatemo-villa-agency.css">
  <link rel="stylesheet" href="mainstyle/assets/css/owl.css">
  <link rel="stylesheet" href="mainstyle/assets/css/animate.css">
</head>

<body>

  <!-- Page content -->
  <div class="contact-page section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <h2>Edit Property</h2>
          <form action="update_property.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="Houseid" value="<?php echo $row['Houseid']; ?>">

            <!-- House Name -->
            <div class="form-group">
              <label for="name">House Name</label>
              <input type="text" name="name" id="name" value="<?php echo $row['Housename']; ?>" required class="form-control">
            </div>

            <!-- Place -->
            <div class="form-group">
              <label for="email">Place</label>
              <input type="text" name="email" id="email" value="<?php echo $row['Place']; ?>" required class="form-control">
            </div>

            <!-- District -->
            <div class="form-group">
              <label for="contactno">District</label>
              <input type="text" name="contactno" id="contactno" value="<?php echo $row['District']; ?>" class="form-control">
            </div>

            <!-- State -->
            <div class="form-group">
              <label for="adhr1">State</label>
              <input type="text" name="adhr1" id="adhr1" value="<?php echo $row['State']; ?>" required class="form-control">
            </div>

            <!-- Rent -->
            <div class="form-group">
              <label for="rent">Rent Amount</label>
              <input type="number" name="rent" id="rent" value="<?php echo $row['Amount']; ?>" required class="form-control">
            </div>

            <!-- Description -->
            <div class="form-group">
              <label for="dis">Description</label>
              <input type="text" name="dis" id="dis" value="<?php echo $row['Description']; ?>" required class="form-control">
            </div>

            <!-- Room and Bathroom types can also be updated similarly -->

            <div class="form-group">
              <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="mainstyle/vendor/jquery/jquery.min.js"></script>
  <script src="mainstyle/vendor/bootstrap/js/bootstrap.min.js"></script>
</body>

</html>
