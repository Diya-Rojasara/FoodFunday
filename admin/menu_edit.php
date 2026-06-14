<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include 'header.php';
include 'connect.php';
if(isset($_GET['m_id']))
{
    $query = $conn->prepare("select * from menu where m_id = ?");
    $query->bind_param("i", $_GET['m_id']);
    $query->execute();
    $result = $query->get_result();
    $menu = $result->fetch_assoc();
    $query->close();
}
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $title=$_POST["title"];
    $price=$_POST["price"];
    $targetFile=$_POST["old_photo"];
    $m_id=$_POST["m_id"];
    $c_id=$_POST["c_id"];
    if(!empty($_FILES['photo']['name']))
    {
       if(!empty($targetFile) && file_exists($targetFile))
       {
           unlink($targetFile);
       }
       $allowedTypes=["jpeg","jpg","gif","png"];
       $fileExt=pathinfo($_FILES['photo']['name'],PATHINFO_EXTENSION);
       if(!in_array(strtolower($fileExt), $allowedTypes))
       {
           die("Invalid file type. Only jpg, gif and png allowed");
       }
       $uploadDir="photo/";
       $fileName=uniqid("menu_",true).".".$fileExt;
       $targetFile=$uploadDir.$fileName;
       if(!move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile))
       {
           die("Error uploading file");
       }
       
    }
    $query=$conn->prepare("update menu set title=?,price=?,photo=?,c_id=? where m_id=?");
    $query->bind_param("sisii",$title,$price,$targetFile,$c_id,$m_id);
    $query->execute();
    $query->close();
    header("Location: menuview.php");
    exit();
    
}
?>
<div class="row" style="margin-top:50px; margin-bottom: 50px; background-color:powderblue">
<div class="col-md-12">
 <div class="container" >
      <h2  style="text-align:center;font-size:40px; font-family:Candara;" >
       Edit Menu
    </h2>
	</div>
</div>
    <div class="col-md-12">
                    <div class="container" style="border-style:solid; background-color:white;">
					<div class="col-md-12">
                        <div class="panel-body">
                            <form role="form" method="post" action="<?php echo $_SERVER['PHP_SELF'];?>" enctype="multipart/form-data">
                                <input type="hidden" value="<?php echo $menu["m_id"];?>" name="m_id">
                                        <div class="form-group">
                                            <label>Name</label>
                                             <span><input name="title" value="<?php echo $menu['title'];?>" type="text" class="form-control" style="border-color:black"></span>					
                                          
                                        </div>
                                 <div>
                        <span><label>Price</label></span>
                        <span><input name="price"  value="<?php echo $menu['price'];?>" type="text" class="form-control" style="border-color:black"></span>
                    </div>
                                
                                 <div class="form-group">
							
                        <span><label>select photo</label></span>
                       <input type="hidden" name="old_photo" value="<?php echo $menu['photo'];?>" />
                       
                       <img src="<?php echo $menu['photo'];?>" width="100" height="100">
                       <input style="border-color:black" class="form-group" type="file" name="photo" title="Please choose an image" accept="image/*"/>
                                        </div>
                    

										<div class="form-group">
								 <label>Choose Category</label>
								 <select class="text1" name="c_id">
  <%
                                <?php
                                $query = "select * from category";
                                $result = $conn->query($query);
                                while($row=$result->fetch_assoc())
                                {
                                    if($row['c_id']==$menu["c_id"])
                                    {
                                ?>
  <option value='<?php echo $row['c_id']?>' selected><?php echo $row['cname'];?></option>
                                    <?php }
                                    elseif($row['c_id']!=$menu["c_id"])
                                    {
                                        ?>
                                   <option value='<?php echo $row['c_id']?>'><?php echo $row['cname'];?></option>
                                    
                                    <?php
                                    }
                                    } ?>                          </select>
									
                                        </div>
                                                  <button type="submit" class="btn btn-success">Update</button>
                                        <button type="reset" class="btn btn-primary">Reset Fields</button>
       
                                       
                                        
                                                    
                                             
                                            

                                    </form>
                            </div>
                        </div>
                </div>

            </div>

    </div>
<?php
 mysqli_close($conn);
include 'afooter.php'; 
?>