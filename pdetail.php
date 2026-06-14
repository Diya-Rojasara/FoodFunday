<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
?>
<?php include "header.php";
 require 'admin/connect.php';
?>
<style>
 
.main1 {
    max-width: 1200px;
    margin: auto;
    padding: 20px;
}

h1 {
    color: gold;
    font-size: 28px;
    text-transform: uppercase;
    font-weight: bold;
    text-align: center;
}

.product-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.product-box img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.product-info {
    flex: 1;
    padding: 20px;
    text-align: center;
}

.product-info h2 {
    color: #964B00;
    font-size: 22px;
    margin-bottom: 10px;
}

.price {
    font-size: 20px;
    color: #D2691E;
    font-weight: bold;
}

button {
    background: gold;
    color: black;
    padding: 10px 15px;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: darkgoldenrod;
}
    
    
    
    
    
</style>
<?php
   if(isset($_GET['m_id']))
   {   
   $query=$conn->prepare("select m_id,title,price,photo from menu where m_id=?");
   $query->bind_param("i",$_GET['m_id']);
   $query->execute();
   $result=$query->get_result();
   $row=$result->fetch_assoc();
   $query->close();
   }
?>

 <!-- Start header -->
	<div class="all-page-title page-breadcrumb">
		<div class="container text-center">
			<div class="row">
				<div class="col-lg-12">
					<h1>Product Detail</h1>
				</div>
			</div>
		</div>
	</div>
	<!-- End header -->



	<div class="about-section-box">
		
<div class="main1">
    <div class="row">
        <!-- Product Image -->
        <div class="col-lg-6 col-md-6">
            <img src="admin/<?php echo $row['photo'];?>" style="width:400px;height:300px" class="img-fluid">
        </div>

        <!-- Product Details -->
        <div class="col-lg-6 col-md-6 text-center">
            <div class="inner-column">
                <h1 style="font-size: 55px;">
                    <span><?php echo $row['title'];?></span>
                </h1>
                <h3 style="font-size: 20px; color:black; font-family: Arial, sans-serif;">
                    <?php echo $row['price'];?> Rs/-
                </h3>
                <form action="cart_code.php" method="post">
                     <input type="hidden" name="m_id" value="<?php echo $row['m_id'];?>">
                    <br>
                    <button type="submit" class="btn-btn-primary"  style="font-size:large">Add To Cart </button>
                    
                    
                   
                </form>
                
                
                

                   </div>
            </div>
       </div>
     </div>
  </div>
<?php include "footer.php"?>