<?php include "header.php";
if(isset($_SESSION["userid"]))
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
					<h1>Thank you</h1>
				</div>
			</div>
		</div>
	</div>
<p style="margin-top:1px">
</p>

 <div class="about-section-box">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-6">
					<img src="images/about-img.jpg" alt="" class="img-fluid">
				</div>
				<div class="col-lg-6 col-md-6 text-center">
					<div class="inner-column">
						<h1>Thank you <span>For Your Order!</span></h1>
						
                                                <p>  Your Order has been successfully placed.
                                                   We appreciate your trust in us and will start preparing your food right away.
                                                You will receive a confirmation soon
                                                </p>
                                                
						<a class="btn btn-lg btn-circle btn-outline-new-white" href="index.php">Back To Home</a>
                                                <a class="btn btn-lg btn-circle btn-outline-new-white" style="margin-left: 5px;" href="order.php">Show Order</a>
					</div>
				</div>
				
			</div>
		</div>
	</div>
	<!-- End About -->
	

<jsp:include page="footer.jsp"/>
