<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
require 'admin/connect.php';
if(isset($_SESSION["userid"]))
{
    
}
else
{
    header("Location: login.php");
    exit();
}

$u_id=$_SESSION['userid'];
$cart_id = $_POST["cart_id"];
$quantity = $_POST["quantity"];

    if (isset($cart_id) && isset($quantity)) {
            $query=$conn->prepare("SELECT price FROM menu WHERE m_id = (SELECT m_id FROM addtocart WHERE a_id = ?)");
            $query->bind_param("i",$cart_id);
            $query->execute();
            $query->bind_result($price);
            $query->fetch();
            $query->close();
            $totalPrice = $price * $quantity;

                // Update the cart with the new quantity and price
                $query=$conn->prepare("UPDATE addtocart SET qty = ?, price = ? WHERE a_id = ?");
                $query->bind_param("iii", $quantity,$totalPrice,$cart_id);
                $query->execute();
                $query->close();
                
            }

            // Redirect to cart page
            header("Location: cart.php");

       mysqli_close($conn);
    
?>