<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include "header.php";
require 'admin/connect.php';
if(isset($_SESSION["userid"]))
{
    
}
else
{
    header("Location: login.php");
    exit();
}
$u_id=$_SESSION['userid'];
$query=$conn->prepare("SELECT c.a_id, p.title, p.photo, c.qty, p.price FROM addtocart c INNER JOIN menu p ON c.m_id = p.m_id WHERE c.u_id = ?");
$query->bind_param("i",$u_id);
$query->execute();  
$result=$query->get_result();
$query->close();



?>

    <link rel="stylesheet" href="admin/css/tabel.css">



    






    	
	<!-- Start All Pages -->
	<div class="all-page-title page-breadcrumb">
            
		<div class="container text-center">
			<div class="row">
				<div class="col-lg-12">
					<h1>VIEW CART</h1>
				</div>
			</div>
		</div>
	</div>
	<!-- End All Pages -->
       <div class="panel-body">
						
                            <div class="table-responsive">
							
                                <table class="table table-striped table-bordered table-hover">
                          
   
                
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                
               <?php
                    $count =1;
                    $grandTotal=0;
                    while($row=$result->fetch_assoc())
                    {
                        $a_id=$row["a_id"];
                        $title=$row["title"];
                        $image=$row["photo"];
                        $qty=$row["qty"];
                        $price=$row["price"];
                        $total=$qty * $price;
                        $grandTotal += $total;
                       
                    ?>
                    <tr>
                        
                <td><?php echo $count; ?></td>
                <td><?php echo $title; ?></td>
                <td><img src="admin/<?php echo $image; ?>" alt="Product Image" width="150" height="100"></td>
                <td><?php echo $price; ?></td>
                <td>
                    <form action="updatecart.php" method="post">
                        <input type="number" name="quantity" min="1" max="10" value="<?php echo $qty?>" size="2">
                        <input type="hidden" name="cart_id" value="<?php echo $a_id;?>">
                        <button type="submit" class="btn btn-success">Update</button>
                    </form>
                </td>
                <td><?php echo $total; ?></td>
                <td>
                    <a href="delete_cart.php?cart_id=<?php echo $a_id; ?>" class="btn btn-danger">Delete</a>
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
        
           <table class="table table-striped table-bordered table-hover">
					<tr>
                                            <td colspan="4" style="text-align:right">Grand Total</td>
<td colspan="2"><?php echo $grandTotal ?>
                                        </tr>
            </table>
        
    <a href="address.php" class="btn btn-primary" style="margin-bottom: 10px; margin-left:10px">Order Now</a>


</html>

<?php 
mysqli_close($conn);
include 'footer.php';?>



        
