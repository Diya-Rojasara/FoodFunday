<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include 'header.php';
require 'connect.php';
if(isset($_GET['c_id']))
{
   $query = $conn->prepare("select photo from category where c_id = ?");
   $query->bind_param("i",$_GET['c_id']);
   $query->execute();
   $query->bind_result($image);
   $query->fetch();
   $query->close();
   if(!empty($image) && file_exists($image))
   {
       unlink($image);
   }
   $query = $conn->prepare("delete from category where c_id = ?");
   $query->bind_param("i",$_GET["c_id"]);
   $query->execute();
   $query->close();
   header("Location:categoryview.php");
   exit();
   
}
$query = "select * from category";
$result = $conn->query($query);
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

                     <div class="col-md-12 col-sm-8 col-xs-12">

                         <div class="panel panel-success" style="margin-top:15px;">
                        <div class="panel-heading" style="font-size:xx-large; ">
                           View Category
                        </div>
						
						
        <div class="row">
            <div class="col-md-12" style="margin-bottom:30px;">
                <a href="categoryadd.php" class="btn btn-primary" style="font-size:medium; margin-top: 15px; margin-left:10px;">Add Category</a>
                
                            </div>

        </div>
		
		
                        <div class="panel-body">
						
                            <div class="table-responsive">
							
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                           
                                            <th>Category Name</th>
                                            <th>Image</th>
                                           <th colspan="2">Action</th>
											
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                              
                    <?php
                    $count = 1;
                    while($row=$result->fetch_assoc())
                    {
                        
                    ?>
                    <tr>
                        <td><?php echo $count;?></td>
                        
                        <td><?php echo htmlspecialchars($row['cname']);?></td>
                        <td>
                            <?php
                            if(!empty($row['photo'])):
                            
                            ?>    
                            
                            <img src="<?php echo $row['photo'];?>" style="width:200px;height:200px;">
                            <?php
                            else:
                                echo 'No image';
                            
                            endif;
                            ?>
                        </td>

                        <td><a href="category_edit.php?c_id=<?php echo $row['c_id'];?>" class="btn btn-success">Edit</a>
                        <a href='categoryview.php?c_id=<?php echo $row['c_id'];?>' class="btn btn-danger"> Delete</a></td>
                    </tr>
                    <?php
                    $count++;
                    }
                    ?>
                   
                                    
</tbody>
                                </table>
								
                            </div>
							
                        </div>
                    </div>
                    
<?php
include 'afooter.php';
?>