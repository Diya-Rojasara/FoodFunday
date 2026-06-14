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
    $title = trim($_POST['title']);
    $price = intval($_POST['price']);
    $targetFile="";
    $c_id = $_POST['c_id'];
    if(!empty($_FILES['img']['name']))
    {
      $allowedTypes=["jpeg","jpg","png","gif"];
      $fileExt=pathinfo($_FILES['img']['name'],PATHINFO_EXTENSION);
      if(!in_array(strtolower($fileExt), $allowedTypes))
      {
          die("Invalid file type. Only JPG, PNG, and GIF allowed");
      }
      $uploadDir="photo/";
      
      $fileName= uniqid("menu_",true).".".$fileExt;
      $targetFile=$uploadDir.$fileName;
      if(!move_uploaded_file($_FILES['img']['tmp_name'], $targetFile))
      {
          die("Error uploading image");
      }
      
    }
    $query=$conn->prepare("insert into menu(title,price,photo,c_id) values(?,?,?,?)");
    $query->bind_param("sisi",$title,$price,$targetFile,$c_id);
    $query->execute();
    $query->close();
    
}
?>
<div class="row" style="margin-top:50px; margin-bottom: 50px; background-color:powderblue">
<div class="col-md-12">
 <div class="container" >
      <h2  style="text-align:center;font-size:40px; font-family:Candara;" >
       Add a Menu
    </h2>
	</div>
</div>
    <div class="col-md-12">
                    <div class="container" style="border-style:solid; background-color:white;">
					<div class="col-md-12">
                        <div class="panel-body">
                            <form role="form" method="post" action="<?php echo $_SERVER['PHP_SELF'];?>" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label>Name</label>
                                             <span><input class="form-control"  name="title" type="text" required pattern="[A-Za-z\s]+"  title="Must include letters" style="border-color:black"></span>					
                                          
                                        </div>
                                 <div>
                        <span><label>Price</label></span>
                        <span><input name="price" type="number" class="form-control" style="border-color:black"></span>
                    </div>
                                
                                 <div class="form-group">
								 <label>image</label>
                                                                 <input required type="file" class="form-control" name="img" style="border-color:black" accept="image/*"/>
                                            
											
											
											
                                        </div>
                                 
                                
                                
										<div class="form-group">
								 <label>Choose Category</label>
								 <select class="text1" name="c_id">
                                <?php
                                $result=$conn->query("select * from category");
                                while($row=$result->fetch_assoc())
                                {
                                ?>
                                <option value='<?php echo $row['c_id'];?>'><?php echo $row['cname'];?></option>
                                <?php } ?>
                            </select>
									
                                        </div>
                                                  <button type="submit" class="btn btn-success">Add </button>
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