<?php
    include('connection.php');

if(isset($_POST["approve"])){
    $id=$_POST['ownerid'];
    $update_sql="update owner_tbl set status='Approved' WHERE ownerid='$id'";
    if(mysqli_query($conn,$update_sql))
    {
      $sql="SELECT * FROM owner_tbl  WHERE ownerid='$id'";

    $result=mysqli_fetch_array(mysqli_query($conn,$sql));

      ?>
      <script type="text/javascript" src="swal/jquery.min.js"></script>
                <script type="text/javascript" src="swal/bootstrap.min.js"></script>
                <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                            // SweetAlert initialization code goes here
                            Swal.fire({
                                icon: 'success',
                                text: 'Successfully Approved',
                                didClose: () => {
                                    window.location.replace("Admin_Home.php?page=Pending");
                                }
                            });
                        });
                </script>
                <?php
        //header('location:admin_home.php?page=kudumbasree');
        exit();
    }
    else
    {
        echo"error deleting record:".mysqli_error($conn);
    }
}elseif(isset($_POST["delete"])){
    $id=$_POST['ownerid'];

    $sql="SELECT * FROM owner_tbl  WHERE ownerid='$id'";

    $result=mysqli_fetch_array(mysqli_query($conn,$sql));

    $email=$result['Email'];

    $del_sql="DELETE FROM login_tbl WHERE Email='$email'";
    if(mysqli_query($conn,$del_sql)){

      $update_sql="delete from owner_tbl WHERE ownerid='$id'";
      if(mysqli_query($conn,$update_sql))
      {
        ?>
        <script type="text/javascript" src="swal/jquery.min.js"></script>
                <script type="text/javascript" src="swal/bootstrap.min.js"></script>
                <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                            // SweetAlert initialization code goes here
                            Swal.fire({
                                icon: 'success',
                                text: 'Successfully Deleted',
                                didClose: () => {
                                  window.location.replace("Admin_Home.php?page=Pending");
                                }
                            });
                        });
                </script>
                <?php
         //header('location:admin_home.php?page=kudumbasree');
          exit();
      }
      else
      {
          echo"error deleting record:".mysqli_error($conn);
      }
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="page-inner">
            <div
              class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4"
            >
              <div>
                <h3 class="fw-bold mb-3">Pending Approvals</h3>
              </div>
            </div>
            <div class="row">

            <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">Basic</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table
                        id="basic-datatables"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                            <th>Sl.no</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact No.</th>
                            <th></th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>
                            <?php
                            include('connection.php');
                            $count=0;
                            $sql="select * from owner_tbl where status='pending'";
                            $result=mysqli_query($conn,$sql);
                            while($row=mysqli_fetch_array($result)){
                            $count++;
                            ?>
                          <tr>
                            <td><?php echo $count;?></td>
                            <td><?php echo $row['Name'];?></td>
                            <td><?php echo  $row['Contactno'];?></td>
                            <td><?php echo  $row['Email'];?></td>
                            <form method="POST" action="">
                            <td>
                                <input type="hidden" value="<?php echo $row['ownerid']; ?>" name="ownerid">
                                <input type="submit" name="approve" value="Approve" class="btn btn-info">

                            </td>
                            <td>
                            <input type="submit" name="delete" value="Delete" class="btn btn-danger"></td>
                            </form>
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
</body>
</html>