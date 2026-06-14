
<?php 
include "header.php";
 include "connect.php";
if(isset($_GET["o_id"]))
    {
        $o_id=$_GET["o_id"];
        $query=$conn->prepare("delete from ordermaster where o_id=?");
        $query->bind_param("i",$o_id);
        $query->execute();
        $query->close();

    }
 ?>




    <link rel="stylesheet" href="tabel.css">
<?php
 $query=$conn->prepare("SELECT o.*, m.title, m.photo, m.price, u.name FROM ordermaster AS o INNER JOIN menu AS m ON m.m_id=o.m_id INNER JOIN usermaster AS u ON u.u_id=o.u_id");
                                       
 $query->execute();
 $result=$query->get_result();
 $query->close();
       
?>

<div class="all-page-title page-breadcrumb">
    <div class="container text-center">
        <div class="row">
            <div class="col-lg-12">
                <h1>VIEW ORDER</h1>
            </div>
        </div>
    </div>
</div>

<div class="cartmain" style="margin-top: 30px; margin-bottom: 30px;">
    <table class="table table-striped table-bordered table-hover">
        <thead>
            <tr>
                <th>#</th>
                            <th>Menu Name</th>
                            <th>Image</th>
                            <th>Quantity</th>
                            <th>Total Price</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Address</th>
                            <th>User</th>
                            <th colspan="2">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $count = 1;
                while ($_row=$result->fetch_assoc()) {
                    $o_id = $_row["o_id"];
                    $title = $_row["title"];
                    $image = $_row["photo"];
                    $qty = $_row["qty"];
                    $price = $_row["price"];
                    $date = $_row["date"];
                    $status = $_row["status"];
                    $address = $_row["address"];
                    $name=$_row['name'];
            ?>
            <tr>
                <td><?php echo $count; ?></td>
                <td><?php echo $title; ?></td>
                <td><img src="<?php echo $image; ?>" alt="Product Image" width="100" height="80"></td>
                <td><?php echo $qty; ?></td>
                <td><?php echo $price; ?></td>
                <td><?php echo $date; ?></td>
                <td><?php echo $status; ?></td>
                <td><?php echo $address; ?></td>
                <td><?php echo $name; ?></td>
                <td>
                     <a href="orderview.php?o_id=<?php echo $o_id;?>" onclick='confirm("Are you sure want to delete")' class="btn btn-danger">Delete</a>
                     <a href='update.php?o_id=<?php echo $o_id;?>' class="btn btn-success">Update</a>
                           
                </td>
            </tr>
            <?php
                $count++;
                }
            ?>
        </tbody>
    </table>
</div>



<?php include "afooter.php";?>        
