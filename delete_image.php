<?php
// Include database connection
include 'connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Prepare SQL to get the image path
    $sql = "SELECT image FROM gallery_tbl WHERE imageid = '$id'";
    $result = mysqli_fetch_array(mysqli_query($conn, $sql));
    $image = $result['image'];
    
    // Delete the image file from the server
    if ($image && file_exists("uploads/$image")) {
        unlink("uploads/$image");
    }
    
    // Delete the record from the database
    $sql = "DELETE FROM gallery_tbl WHERE imageid ='$id'";
    mysqli_query($conn, $sql);
    
    // Respond with success
    echo 'Success';
} else {
    // Respond with error if no ID is provided
    echo 'Error';
}
?>