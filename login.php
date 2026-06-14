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
    $email=trim($_POST['email']);
    $password=trim($_POST['password']);
    if(!empty($email) && !empty($password))
    {
        $query=$conn->prepare("select u_id,password from usermaster where email=?");
        $query->bind_param("s",$email);
        $query->execute();
        $result=$query->get_result();
        
        $row=$result->fetch_assoc();
           
        if($row)
        {
            $user_id=$row["u_id"];
            $hashed_password=$row["password"];
            
            if(password_verify($password,$hashed_password))
            {
                $_SESSION["email"]=$email;
                $_SESSION["userid"]=$row["u_id"];
                ?>
<script>
    window.alert("Logged in successfully");
    window.location.href="index.php";
    </script>
<?php
            }
            else
            {
            $error="Invalid username or password";
            }
            
           
            
        }
        else
        {
            $error="Invalid username or password";
        }
        $query->close();
    }
    else
    {
        $error="Please fill in both fields";
    }
}
?>
<!-- Start All Pages -->
	<div class="all-page-title page-breadcrumb">
            
		<div class="container text-center">
			<div class="row">
				<div class="col-lg-12">
					<h1>USER LOGIN</h1>
				</div>
			</div>
                   	</div>
	</div>
 <?php if(isset($error)){echo "<center><p style='color:red;font-size:20px;'>$error</p></center>";}?>
	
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
                                    <form  action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
						<div class="row">
						
							<div class="col-md-12">
								<div class="form-group">
                                                                        <input type="email" placeholder="email" class="form-control" name="email" required>

									<div class="help-block with-errors"></div>
								</div> 
							</div>
							<div class="col-md-12">
								<div class="form-group">
                                                                     <input type="Password" class="form-control"  placeholder="Password" name="password" required>

									<div class="help-block with-errors"></div>
								</div> 
							</div>
                                                    
							<div class="col-md-12">
								
								<div class="submit-button text-center">
									<button class="btn btn-common" id="submit" type="submit">LOGIN</button>
									<div id="msgSubmit" class="h3 text-center hidden"></div> 
									<div class="clearfix"></div> 
								</div>
							</div>
						</div>            
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- End Contact -->
	

<?php include 'footer.php';?>