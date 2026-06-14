<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


include 'header.php';
require 'admin/connect.php';
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $name = trim($_POST['name']);
    $address=trim($_POST['address']);
    $city=trim($_POST["city"]);
    $number = $_POST['number'];
    $email=trim($_POST['email']);
    $password=trim($_POST['password']);
    $hashed_password= password_hash($password, PASSWORD_DEFAULT);
    $query=$conn->prepare("insert into usermaster(name, address,city, number,email,password) values(?,?,?,?,?,?)");
    $query->bind_param("sssiss",$name,$address,$city,$number,$email,$hashed_password);
    $query->execute();
    $query->close();
?>
<script type="text/javascript">
    window.alert("Registered successfully");
    window.location.href="register.php";
</script>
<?php
}
?>
<!-- Start All Pages -->
	<div class="all-page-title page-breadcrumb">
            
		<div class="container text-center">
			<div class="row">
				<div class="col-lg-12">
					<h1>USER REGISTRATION</h1>
				</div>
			</div>
		</div>
	</div>
	<!-- End All Pages -->
	
	<!-- Start Contact -->
<!--	<div class="map-full"></div>-->
	<div class="contact-box">
		<div class="container">
			<div class="row">
<!--				<div class="col-lg-12">
					<div class="heading-title text-center">
						<h2>Contact</h2>
						<p>Lorem Ipsum is simply dummy text of the printing and typesetting</p>
					</div>
				</div>-->
			</div>
			<div class="row">
				<div class="col-lg-12">
                                    <form id="form1" action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
                                                                                            <input type="text" class="form-control"  placeholder="Enter Name" name="name" required pattern="[A-Za-z\s]+" title="Must include letters">
									<div class="help-block with-errors"></div>
								</div>                                 
							</div>
							<div class="col-md-12">
								<div class="form-group">
                                                                        <input type="text" placeholder="Enter Address" class="form-control" name="address" required>

									<div class="help-block with-errors"></div>
								</div> 
							</div>
							<div class="col-md-12">
								<div class="form-group">
                                                                    <input type="text" id="type" class="form-control" placeholder="Enter city" name="city">

									<div class="help-block with-errors"></div>
								</div> 
							</div>
							<div class="col-md-12">
								<div class="form-group"> 
                                                                            <input type="tel" class="form-control"  placeholder="Enter Phone Number" name="number" required>
                                                                <div class="help-block with-errors"></div>
								</div>
                                                            
                                                    </div>
                                                    
                                                    <div class="col-md-12">
								<div class="form-group"> 
                                                                            <input type="email" class="form-control"  placeholder="Enter Email" name="email" required>
                                                                <div class="help-block with-errors"></div>
								</div>
                                                            
                                                    </div>
                                                    
                                                    <div class="col-md-12">
								<div class="form-group"> 
                                                                            <input type="password" class="form-control"  placeholder=" Enter Passowrd" name="password" required>
                                                                <div class="help-block with-errors"></div>
								</div>
                                                        
                                                        
                                                        <div class="submit-button text-center">
									<button class="btn btn-common" id="submit" type="submit">SUBMIT</button>
									<div id="msgSubmit" class="h3 text-center hidden"></div> 
									<div class="clearfix"></div> 
								</div>
                                                            
                                                    </div>
                                                    
                                                    <a href="login.php" style="color:blue;font-size:20px;">Login</a>
                                                    
                                                    
                                                    
						</div>            
					</form>
				</div>
			</div>
		</div>
	</div>


<?php 
mysqli_close($conn);
include "footer.php";?>
