<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
require 'admin/connect.php';
     $u_id = $_SESSION["userid"];
    if (isset($_SESSION["userid"])) {
        
    }
    else
    {
        header("Location:login.php");
        exit();
    }

     $cartId = $_GET["cart_id"];

    if (isset($cartId)) {
        $query=$conn->prepare("DELETE FROM addtocart WHERE a_id = ?");
        $query->bind_param("i",$cartId);
        $query->execute();
        $query->close();
    }
    header("Location: cart.php");
    exit();
    mysqli_close($conn);
    
    
           
?>

