<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include 'header.php';
require 'admin/connect.php';
if(isset($_SESSION["userid"]))
{
    
}
 else {
header("Location:login.php");
exit();
}
    if(isset($_GET['o_id']))
    {
        $query=$conn->prepare("delete from ordermaster where o_id=?");
        $query->bind_param("i",$_GET["o_id"]);
        $query->execute();
        $query->close();
     }
     
 ?>




    <link rel="stylesheet" href="tabel.css">


<?php
    // Database connection
   $u_id = $_SESSION["userid"];
   $query = $conn->prepare("SELECT o.o_id, m.title, m.photo, o.qty, o.price, o.date, o.status, o.address FROM ordermaster o INNER JOIN menu m ON o.m_id = m.m_id WHERE o.u_id = ?");
   $query->bind_param("i",$u_id);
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
<div class="panel-body">
						
                            <div class="table-responsive">
	
   <table class="table table-striped table-bordered table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>Product Image</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Date</th>
                <th>Status</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $count = 1;
                while ($row=$result->fetch_assoc()) {
                    $o_id = $row["o_id"];
                    $title = $row["o_id"];
                    $image =$row["photo"];
                    $qty = $row["qty"];
                    $price = $row["price"];
                    $date = $row["date"];
                    $status = $row["status"];
                    $address = $row["address"];
                   
            ?>
            <tr>
                <td><?php echo $count;?></td>
                <td><?php echo $title;?></td>
                <td><img src="admin/<?php echo $image;?>" alt="Product Image" width="100" height="80"></td>
                <td><?php echo $qty;?></td>
                <td><?php echo $price;?></td>
                <td><?php echo $date;?></td>
                <td><?php echo $status;?></td>
                <td><<?php echo $address;?></td>
                <td>
                    <?php if ($status=="Pending") { ?>
                        <a href="order.php?o_id=<?php echo $o_id;?>" class="btn btn-danger">Cancel</a>
                    <?php } ?>
                </td>
            </tr>
            <?php
                $count++;
                }
            ?>
        </tbody>
    </table>
</div>
</div>


<?php 
mysqli_close($conn);
include "footer.php";?>        
