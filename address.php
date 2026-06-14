<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

include "header.php";
require 'admin/connect.php';
if(isset($_SESSION['userid']))
{
    
}
 else {
header("Location:login.php");
exit();
}
?>
	<div class="all-page-title page-breadcrumb">
		<div class="container text-center">
			<div class="row">
				<div class="col-lg-12">
					<h1>DELIVERY ADDRESS</h1>
				</div>
			</div>
		</div>
	</div>

<?php
   $u_id = $_SESSION["userid"];
    

       $query = $conn->prepare("SELECT address FROM usermaster WHERE u_id = ?");
       $query->bind_param("i",$u_id);
       $query->execute();
       $query->bind_result($address);
       $query->fetch();
       $query->close();
            ?>

<!-- Order Form -->
<section class="contact_section layout_padding section">
    <div class="container">
       
        <div class="">
            <div class="row">
                <div class="col-md-6 mx-auto">
                    <form method="post" action="checkout.php">
                        <div class="contact_form-container">
                            <div style="margin-top: 25px;">
                                <textarea rows="5" cols="55" name="address"><?php echo $address; ?></textarea>
                            </div>
                            <div class="mt-5 d-flex justify-content-center">
                                <button type="submit"  style="margin-bottom: 15px; "  class="btn btn-primary">Order Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
mysqli_close($conn);
include "footer.php";?>