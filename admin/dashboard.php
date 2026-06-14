<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include 'header.php';
require 'connect.php';
?>
<link href="dashbord.css" type="text/css" rel="stylesheet">
<div class="content-wrapper">
    <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                ADMIN DASHBOARD
            </div>    
            </div>
        
        <div class="container">
    <div class="row">
        <div class="col-lg-4 col-sm-6">
            <div class="card-box bg-blue">
                <div class="inner">
                    <?php
                    $result=$conn->query("select count(*) from category");
                    $count=$result->fetch_assoc();
                    echo $count['count(*)'];
                    ?>
                    <p>Category</p>
                </div>
                <div class="icon">
                    <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
                </div>
                <a href="categoryview.php" class="card-box-footer">View More <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
                    
 <div class="col-lg-4 col-sm-6">
            <div class="card-box bg-purple">
                <div class="inner">
                    <?php
                    $result=$conn->query("select count(*) from menu");
                    $count=$result->fetch_assoc();
                    echo $count['count(*)'];
                    ?>
                    
                    <p>Menu</p>
                </div>
                <div class="icon">
                    <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
                </div>
                <a href="menuview.php" class="card-box-footer">View More <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div> 
        <div class="col-lg-4 col-sm-6">
            <div class="card-box bg-blue">
                <div class="inner">
                    <?php
                    $result=$conn->query("select count(*) from usermaster");
                    $count=$result->fetch_assoc();
                    echo $count['count(*)'];
                    ?>
                    
                    <p>Users</p>
                </div>
                <div class="icon">
                    <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
                </div>
                <a href="userview.php" class="card-box-footer">View More <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div> 
        <div class="col-lg-4 col-sm-6">
            <div class="card-box bg-purple">
                <div class="inner">
                    <?php
                    $result=$conn->query("select count(*) from ordermaster");
                    $count=$result->fetch_assoc();
                    echo $count['count(*)'];
                    ?>
                    
                    <p>Orders</p>
                </div>
                <div class="icon">
                    <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
                </div>
                <a href="orderview.php" class="card-box-footer">View More <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div> 
    </div>
        </div>
    </div>
</div>
<?php
include 'afooter.php';
?>

