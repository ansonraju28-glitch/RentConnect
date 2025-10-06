<?php
    include('connection.php');
    $sql = "SELECT * FROM tbl_booking";
    $result = $conn->query($sql);
            ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
    </style>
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
                      <h2>Booking Information</h2>
        <thead>
            <tr>
                <th>Sl.No</th>
                <th>House Name</th>
                <th>Customer NAME</th>
                <th>Date</th>
                <th>Payment Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $count=0;
            // Check if there are any rows returned from the query
            if ($result->num_rows > 0) {
                // Output each row as a table row
                while($row = $result->fetch_assoc()) {
                    $houseid=$row["house_id"];
                    $sq = "SELECT *FROM property_tbl WHERE Houseid='$houseid'";
                    $results = mysqli_query($conn, $sq);
                    $rows = mysqli_fetch_array($results);
                    $userid=$row["customer_id"];
                    $s = "SELECT *FROM user_tbl WHERE user_id='$userid'";
                    $resu = mysqli_query($conn, $s);
                    $ro = mysqli_fetch_array($resu);
                    $count++;
                    echo "<td>" . $count . "</td>";
                    echo "<td>" . $rows["Housename"] . "</td>";
                    echo "<td>" . $ro["Name"] . "</td>";
                    echo "<td>" . $row["date"] . "</td>";
                    echo "<td>" . $row["payment_amount"] . "</td>";
                    echo "<td>" . $row["status"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No bookings available</td></tr>";
            }
            ?>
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