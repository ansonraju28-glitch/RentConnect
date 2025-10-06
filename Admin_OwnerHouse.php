<?php
    include('connection.php');

if(isset($_POST["delete"])){
    $id=$_POST['Houseid'];

    $sql="SELECT * FROM gallery_tbl  WHERE Houseid='$id'";

    $result=mysqli_fetch_array(mysqli_query($conn,$sql));

    $email=$result['Houseid'];

    $del_sql="DELETE FROM gallery_tbl WHERE Houseid='$email'";
    if(mysqli_query($conn,$del_sql)){

      $update_sql="delete from property_tbl WHERE Houseid='$id'";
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
                                    window.location.replace("Admin_Home.php?page=viewhouse");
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
                <h3 class="fw-bold mb-3">Houses</h3>
              </div>
            </div>
            <div class="row">

            <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title"></h4>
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
                            <th>House Name</th>
                            <th>Image</th>
                            <th>Proof</th>
                            <th>Reviews</th>
                            <th></th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>
                            <?php
                            include('connection.php');
                            $count=0;
                            $sql="select * from property_tbl ";
                            $result=mysqli_query($conn,$sql);
                            while($row=mysqli_fetch_array($result)){
                                $sqll="select * from gallery_tbl ";
                            $results=mysqli_query($conn,$sqll);
                            $rows=mysqli_fetch_array($results);
                            $count++;
                            ?>
                          <tr>
                            <td><?php echo $count;?></td>
                            <td><?php echo $row['Housename'];?></td>
                            <td><img src="uploads/<?php echo htmlspecialchars($rows['image']); ?>" style="width: 50px;height: 50px;"></td>
                            <td><img src="uploads/<?php echo htmlspecialchars($row['Image']); ?>" style="width: 50px;height: 50px;"></td>
                            <td><form method="GET" action="Admin_OwnerHouseReview.php" style="display: flex; gap: 10px;">
    <input type="hidden" name="Houseid" value="<?php echo htmlspecialchars($row['Houseid']); ?>">
    <button type="submit" class="btn btn-primary">Review</button>
  </form></td>
                            <form method="POST" action="">
                            <td>
                                <input type="hidden" value="<?php echo $row['Houseid']; ?>" name="Houseid">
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