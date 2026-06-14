<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include "header.php";
require 'connect.php';

    $o_id = $_GET["o_id"];

    if (!empty($o_id)) {
        $query=$conn->prepare("SELECT status FROM ordermaster WHERE o_id = ?");
        $query->bind_param("i",$o_id);
        $query->execute();
        $query->bind_result($status);
        $query->fetch();
        $query->close();
        if(isset($status))
        {
        
?>

<div class="row" style="margin-top:50px; background-color:powderblue">
    <div class="col-md-12">
        <div class="container">
            <h2 style="text-align:center;font-size:40px;">
                Edit Order
            </h2>
        </div>
    </div>
    <div class="col-md-12">
        <div class="container" style="padding-bottom:50px;">
            <div class="col-md-12" style="border-style:solid; background-color:white;">
                <div class="panel panel-info" style="border:none;">
                    <div class="panel-body" style="border:none;">
                        <form action="orderedit.php" method="post">
                            <input type="hidden" name="o_id" value="<?php echo $o_id;?>">
                            <label>Status:</label>
                            <select style="border-color: black" name="status" class="form-control" required>
                                <option value="Pending" <?php echo $status=="Pending"? "selected" : "" ?>>Pnding</option>
                                <option value="Shipped" <?php echo $status=="Shipped"? "selected" : "" ?>>Shipped</option>
                                <option value="Confirmed" <?php echo $status=="Confirmed"? "selected" : "" ?>>Confirmed</option>
                                <option value="Cancelled" <?php echo $status=="Cancelled"? "selected" : "" ?>>Cancelled</option>
                            </select>
                            <div>
                                <button type="submit" style="margin-top:20px; margin-bottom:20px;" class="btn btn-success">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
        } else {
            echo "<div class='alert alert-danger'><strong>Error:</strong> No order found with the provided ID.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'><strong>Error:</strong> Order ID is missing.</div>";
    }
?>

<?php
include "afooter.php";?>
