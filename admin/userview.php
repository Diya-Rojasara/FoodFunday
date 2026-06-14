<?php include "header.php";
require 'connect.php';
   if(isset($_GET["u_id"]))
    {
        $u_id=$_GET["u_id"];
        $query=$conn->prepare("delete from usermaster where u_id=?");
        $query->bind_param("i",$u_id);
        $query->execute();
        $query->close();
       
    }
 ?>
<style>
    
    .table-responsive table tr{
        
        height:20px;
    }
.panel-heading{
	text-align:center;
        color:#0000FF;
	font-weight:bold;
	font:'50px monotype corsiva';
}
</style>
<div class="col-md-12 col-sm-12 col-xs-12">

                      <div class="panel panel-success" style="margin-top:15px;">
                        <div class="panel-heading" style="font-size:xx-large;">
						<center>
                           View User
						   </center>
                        </div>
						
						
						
        <div class="row pad-botm">
           <div class="col-md-12" style="margin-bottom:10px;">
                            </div>

        </div>
		
		
                        <div class="panel-body">
						
                            <div class="table-responsive">
							
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                       <tr>
					<th>#</th>
					<th>User Name</th>
					<th>Address</th>
					<th>City</th>
<!--					<th>Pincode</th>-->
					
					<th>Mobileno</th>
					
					<th>Email</th>
					
					
					
					<th colspan = 2>Action</th>
					</tr>
					
                                    </thead>
                                        <tbody>

                                                     <?php
                                                       $result=$conn->query("select * from usermaster");
                                                       $count =1;

                                                       while($row=$result->fetch_assoc())
                                                       {

                                                       ?>
                                                       <tr>
                                                           <td><?php echo $count++; ?></td>
                                                           <td><?php echo $row['name'];?></td>
                                                           <td><?php echo $row['address'];?></td>
                                                           <td><?php echo $row['city'];?></td>
                                                           <td><?php echo $row['number'];?></td>
                                                           <td><?php echo $row['email'];?></td>
                                                           <td><a href='viewuser.php?u_id=<?php $row['u_id'];?>' class="btn btn-danger"> Delete</a></td>
                                                       </tr>
                                                     <?php
                                                        }
                                                        ?>
                                    
                                    
                                         </tbody>
                                    
                                </table>
								
                            </div>
							
                        </div>
                    </div>

 <?php 
 mysqli_close($conn);
 include "afooter.php";?>
			 
             
        
		
