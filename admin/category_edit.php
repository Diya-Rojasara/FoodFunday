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
    $query=$conn->prepare("select * from category where c_id = ?");
    $query->bind_param("i", $_GET['c_id']);
    $query->execute();
    $result = $query->get_result();
    $category = $result->fetch_assoc();
    $query->close();
    
}
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $cname = $_POST['cname'];
    $c_id = $_POST['c_id'];
    $image=$_POST['old_photo'];
    if(!empty($_FILES['photo']['name']))
    {
        if(!empty($image) && file_exists($image))
        {
        unlink($image);
        }
        $uploadDir="photo/";
        $fileExt=pathinfo($_FILES['photo']['name'],PATHINFO_EXTENSION);
        $allowedTypes=["jpg","jpeg","gif","png"];
       if(!in_array(strtolower($fileExt), $allowedTypes))
       {
           die("Invalid file type. Only jpg, gif and png allowed");
       }
       $fileName=uniqid("category_",true).".".$fileExt;
        $image=$uploadDir.$fileName;
        if(!move_uploaded_file($_FILES['photo']['tmp_name'], $image))
        {
            die("Error uploading image");
        }
        
    }
    $query = $conn->prepare("update category set cname=?, photo=? where c_id = ?");
    $query->bind_param("ssi", $cname,$image,$c_id);
    $query->execute();
    $query->close();
    header('location:categoryview.php');
    exit();
}

?>
<div class="row" style="margin-top:50px; background-color:powderblue " >
<div class="col-md-12">
 <div class="container">
      <h2  style="text-align:center;font-size:40px; " >
       Edit Category
    </h2>
	</div>
</div>
    <div class="col-md-12">
 
<div class="container" style="padding-bottom:50px;">
<div class="col-md-12" style="border-style:solid; background-color:white;">
                     <div class="panel panel-info" style="border:none;">
                        
                        <div class="panel-body" style="border:none;">
   
<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" value="<?php echo $category['c_id'];?>" name="c_id">
                    <div class="from-group">
                        <label>Category Name :</label><br>
                        <span><input class="form-control"  name="cname" value="<?php echo $category['cname'];?>" type="text" required pattern="[A-Za-z\s]+"  title="Must include letters" style="border-color:black"></span>
                    </div>
                    <div class="form-group">
							
                        <span><label>select photo</label></span>
                       <input type="hidden" name="old_photo" value="<?php echo $category['photo'];?>" />
                       
                       <img src="<?php echo $category['photo'];?>" width="100" height="100">
                       <input class="form-group" type="file" name="photo" accept="image/*"/>
                                        </div>
                    <div>
                        <button type="submit" style="margin-top:20px; margin-bottom: 20px;" class="btn btn-success">Update</button>
                    </div>
                </form>
                        </div>
                     </div>
                    </div>
   </div>
    </div>
</div>
<?php
mysqli_close($conn);
include 'afooter.php';
?>
