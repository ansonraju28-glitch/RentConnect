<?php
include 'connection.php';

$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['userid'];
    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];


    // Fetch current password from tbl_login
    $sqluser = "SELECT Email FROM user_tbl WHERE user_id='$user_id'";
    $results = mysqli_query($conn, $sqluser);
    $rows = mysqli_fetch_assoc($results);
    $user_email=$rows['Email'];
    $sql = "SELECT Password FROM login_tbl WHERE Email='$user_email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $storedPassword = $row['Password'];

        // Verify current password
        if (($currentPassword = $storedPassword)) {
            // Hash new password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            // Update password in tbl_login
            $updateSql = "UPDATE login_tbl SET Password='$newPassword' WHERE email='$user_email'";
            if (mysqli_query($conn, $updateSql)) {
                ?>
                <script type="text/javascript" src="swal/jquery.min.js"></script>
                <script type="text/javascript" src="swal/bootstrap.min.js"></script>
                <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                            // SweetAlert initialization code goes here
                            Swal.fire({
                                icon: 'success',
                                text: 'Successfully Updated',
                                didClose: () => {
                                    window.location.replace("user_account.php");
                                }
                            });
                        });
                </script>
                <?php
        //header('location:admin_home.php?page=kudumbasree');
        exit();
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Error updating password: ' . mysqli_error($conn);
            }
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Current password is incorrect.';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'User not found.';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
?>