<?php
session_start();
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $houseid = $_POST['Houseid'];
    $name = $_POST['name'];
    $place = $_POST['email'];
    $district = $_POST['contactno'];
    $state = $_POST['adhr1'];
    $rent = $_POST['rent'];
    $description = $_POST['dis'];

    // Optional: handle image uploads and other fields here
    $sql = "UPDATE property_tbl SET Housename='$name', Place='$place', District='$district', State='$state', Amount='$rent', Description='$description' WHERE Houseid='$houseid'";

    if (mysqli_query($conn, $sql)) {
        header("Location: Owner_housegallery.php");  // Redirect back to the gallery page after update
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
