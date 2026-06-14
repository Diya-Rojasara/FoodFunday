<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include 'header.php';
require 'admin/connect.php';
if(isset($_GET["c_id"]))
{
$c_id=$_GET["c_id"];
$query = $conn->prepare("select * from menu where c_id = ?");
$query->bind_param("i",$c_id);
$query->execute();
$result=$query->get_result();
}
else
{
$result=$conn->query("select * from menu");

}
?>
<link href="css/menu.css" rel="stylesheet">
<div class="all-page-title page-breadcrumb">
		<div class="container text-center">
			<div class="row">
				<div class="col-lg-12">
					<h1>MENU</h1>
				</div>
			</div>
		</div>
	</div>
<p style="margin-top:1px">

	<!-- End header -->
        <div class="body">
        <div class="parent">
            <?php
                while($row=$result->fetch_assoc()){
                    
                
                ?>
            <div class="card">
                 <a href="pdetail.php?m_id=<?php echo $row["m_id"];?>">
                                        <img src="admin/<?php echo $row["photo"];?>" style="width: 250px; height: 190px" alt="<?php echo $row["title"]?>">
                                        </a>
                                        <h3><?php echo $row["title"]?></h3>
                                        <p><?php echo $row["price"]?></p>
            </div>
                                         <?php
                         }
                         ?>

            
        </div>

        </div>
	

<?php 
mysqli_close($conn);
include 'footer.php';?>
