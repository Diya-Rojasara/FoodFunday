<?php
include 'header.php';
require 'admin/connect.php';
?>
<style>
    .lined-heading {
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-size: 20px;
/*        font-weight: bold;*/
        font-family:Palatino Linotype;
        font-color:E8E9EB
	
        
    }

    .lined-heading::before,
    .lined-heading::after {
        content: "";
        flex: 1;
        border-bottom: 2px solid #D3D3D3;
        margin: 0 10px;
    }

.food-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    text-align: center;
}


.food-item {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    justify-content: center;
}

.food-item {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.food-item img {
    width: 100%;
/*    height: 100%;*/
    object-fit: cover;
    border-radius: 8px;
}

.food-item p {
    font-size: 1.1rem;
    padding: 10px;
    color: #333;
}

.food-item:hover {
    transform: scale(1.05);
}

/* Media query */
@media (max-width: 768px) {
    h1 {
        font-size: 1.5rem;
    }

    .food-item p {
        font-size: 1rem;
    }
}

</style>

    
 
	<!-- Start slides -->
	<div id="slides" class="cover-slides">
		<ul class="slides-container">
			<li class="text-center">
				<img src="admin/photo/slider-01.jpg" alt="">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<h1 class="m-b-20"><strong>Welcome To <br> FOODFUNDAY</strong></h1>
							<p class="m-b-40"> "Craving something delicious ? let us deliver <br> 
                                                            Happiness right to your doorstep, fresh and fast <br>
                                                     
						</p>
							
						</div>
					</div>
				</div>
			</li>
			<li class="text-center">
                            <img src="admin/photo/slider2.jpg" alt="">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<h1 class="m-b-20"><strong>Welcome To <br> FOODFUNDAY </strong></h1>
							<p class="m-b-40"> "From our Kitchen to your table ,  <br> 
							experience the joy of amazing flavors delivered to you." </p>
						
						</div>
					</div>
				</div>
			</li>
			<li class="text-center">
                            <img src="admin/photo/slider3.jpg" alt="">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<h1 class="m-b-20"><strong>Welcome To <br> FOODFUNDAY </strong></h1>
							<p class="m-b-40">"Satisfy your hunger with a single click,  <br> 
							 Good food is just a few moments away!".</p>
					
						</div>
					</div>
				</div>
			</li>
		</ul>
		<div class="slides-navigation">
			<a href="#" class="next"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
			<a href="#" class="prev"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
		</div>
	</div>
	<!-- End slides -->
        
    <p style="margin-top:1px">
        <center>
            
           <p style="margin-top:40px"> 
               
            
        </center>
                <!--this is category-->
               
                <div class="category">
                    
                    
                     <h2 class="lined-heading">WHAT'S ON YOUR MIND</h2>
                     <p style="margin-top:30px;" >
                     <div class="food-grid">
                     <?php
                     $result=$conn->query("select * from category");
                     while($row=$result->fetch_assoc())
                     {
                     ?>
                                    <div class="food-item">
                                        <a href="menu.php?c_id=<?php echo $row["c_id"];?>">
                                        <img src="admin/<?php echo $row['photo'];?>" style="width: 200px; height: 200px" alt="<?php echo $row["cname"];?>">
                                        </a>
                                        <p><?php echo $row["cname"];?></p>
                                    </div>
                                                                            
                              
                     <?php
                     }
                     ?>
                         
</div>
                </div>
                
                         <div class="gallery-box">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12">
					
						    <h2 class="lined-heading" style="font-size: 25px; padding-bottom:15px;">Gallery</h2>

						
					
				</div>
			</div>
			<div class="tz-gallery">
				<div class="row">
					<div class="col-sm-12 col-md-4 col-lg-4">
						<a class="lightbox" href="admin/photo/menu_67df9377ed3485.92248564.jpg">
							<img  src="admin/photo/menu_67df9377ed3485.92248564.jpg" alt="Gallery Images" width="1200px" height="500px">
						</a>
					</div>
					<div class="col-sm-6 col-md-4 col-lg-4">
						<a class="lightbox" href="admin/photo/menu_67df93093df288.08653463.jpg">
							<img  src="admin/photo/menu_67df93093df288.08653463.jpg" alt="Gallery Images" width="1200px" height="500px">
						</a>
					</div>
					<div class="col-sm-6 col-md-4 col-lg-4">
						<a class="lightbox" href="admin/photo/menu_67dee53460e312.01774305.jpg">
							<img  src="admin/photo/menu_67dee53460e312.01774305.jpg" alt="Gallery Images" width="1200px" height="500px">
						</a>
					</div>
					<div class="col-sm-12 col-md-4 col-lg-4">
						<a class="lightbox" href="admin/photo/menu_67dee494a8cc48.06534400.jpg">
							<img  src="admin/photo/menu_67dee494a8cc48.06534400.jpg" alt="Gallery Images" width="1200px" height="500px">
						</a>
					</div>
					<div class="col-sm-6 col-md-4 col-lg-4">
						<a class="lightbox" href="admin/photo/menu_67defa926215d7.70168140.jpg">
							<img  src="admin/photo/menu_67defa926215d7.70168140.jpg" alt="Gallery Images" width="1200px" height="500px">
						</a>
					</div> 
					<div class="col-sm-6 col-md-4 col-lg-4">
						<a class="lightbox" href="admin/photo/menu_67dee42c1ac1b1.27993355.jpg">
							<img  src="admin/photo/menu_67dee42c1ac1b1.27993355.jpg" alt="Gallery Images" width="1200px" height="500px">
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
          
	
				
	
<?php
include 'footer.php';
?>

