<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include 'header.php';
require 'connect.php';
if($_SERVER['REQUEST_METHOD']=='POST')
{
   $cname = $_POST['cname'];
   $targetFile="";
   if(!empty($_FILES['img']['name']))
   {
       $allowedTypes=['jpeg','jpg','gif','png'];
       $fileExt = pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION);
       if(!in_array(strtolower($fileExt),$allowedTypes))
       {
           die("Invalid file type. Only jpg, gif and png are allowed");
       }
      $uploadDir='photo/';
       $imageName = uniqid("category_", true).".".$fileExt;
       $targetFile = $uploadDir.$imageName;
       if(!move_uploaded_file($_FILES['img']['tmp_name'], $targetFile))
       {
           die('Error uploading image.');
       }
       
       
   }
   $query = $conn->prepare("insert into category(cname,photo) values(?,?)");
   $query->bind_param("ss",$cname, $targetFile);
   $query->execute();
   $query->close();
}
?>

<div class="row" style="margin-top:50px; background-color:powderblue " >
<div class="col-md-12">
 <div class="container">
      <h2  style="text-align:center;font-size:40px; " >
       Add Category
    </h2>
	</div>
</div>
    <div class="col-md-12">
 
<div class="container" style="padding-bottom:50px;">
<div class="col-md-12" style="border-style:solid; background-color:white;">
                     <div class="panel panel-info" style="border:none;">
                        
                        <div class="panel-body" style="border:none;">
   
<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
                                        <div class="from-group">
                        <label>Category Name :</label><br>
                        <span><input class="form-control"  name="cname" type="text" required pattern="[A-Za-z\s]+"  title="Must include letters" style="border-color:black"></span>
                    </div>
    <div class="form-group">
								 <label>image</label>
                                                                 <input type="file" class="form-control" name="img" style="border-color:black" accept="image/*" required/>
                                            
											
											
											
                                        </div>
                                 
                    <div>
                        <button type="submit" style="margin-top:20px; margin-bottom: 20px;" class="btn btn-success">Add</button>
                        <button type="reset" style="margin-top:20px; margin-bottom: 20px;" class="btn btn-primary">Reset field</button>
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




