<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include 'header.php';
require 'connect.php';
$result=$conn->query("select c.cname,m.* from  category c,menu m where m.c_id=c.c_id");
if(isset($_GET['m_id']))
{
    $query = $conn->prepare("select photo from menu where m_id = ?");
    $query->bind_param("i",$_GET['m_id']);
    $query->execute();
    $query->bind_result($image);
    $query->fetch();
    $query->close();
    
    
    if(!empty($image) && file_exists($image))
    {
        unlink($image);
    }
    $query = $conn->prepare("delete from menu where m_id = ?");
    $query->bind_param("i",$_GET["m_id"]);
    $query->execute();
    $query->close();
    header('Location: menuview.php');
    exit();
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
                        <div class="panel-heading" style="font-size:xx-large; ">
                           View Menu
                        </div>
						
					
						
        <div class="row">
            <div class="col-md-12" style="margin-bottom:30px; ">
                <a href="addmenu.php" class="btn btn-primary" style="font-size:medium; margin-top: 10px; margin-left: 5px;">Add Menu</a>
                
                            </div>

        </div>
		
		
                        <div class="panel-body">
						
                            <div class="table-responsive">
							
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Price</th>
                                            <th>Image</th>
                                            <th>Category Name</th>
                                            
											 <th colspan="2">Action</th>
                                        </tr>
                                        
                     <?php
                     $count = 1;
                     while($row = $result->fetch_assoc())
                     {
                     ?>
                    <tr>
                         <td><?php echo $count;?></td>

                        <td><?php echo $row['title'];?></td>
                        <td><?php echo $row['price'];?></td>
                        <?php
                        if(!empty($row['photo'])):
                        ?>
                        <td><img src="<?php echo $row['photo'];?>" style="width:200px;height: 200px"></td>
                        <?php
                        else:
                            echo "No image";
                        
                        endif;
                        ?>
                        <td><?php echo $row["cname"];?></td>
                        <td><a href="menu_edit.php?m_id=<?php echo $row['m_id'];?>" class="btn btn-success">Edit</a> 
                            <a href="menuview.php?m_id=<?php echo $row['m_id'];?>" class="btn btn-danger"> Delete</a></td>
                    </tr>
                    <?php
                     
                    $count++;
                     }
                    ?>
                
                                    </thead>
                                    <tbody>

                                        <tr>
                                           </tr>

                                    </tbody>
                                </table>
								
                            </div>
							
                        </div>
                    </div>
<?php
                    mysqli_close($conn);
include 'afooter.php';
?>