<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
session_start();
require 'admin/connect.php';
if(isset($_SESSION["userid"]))
{
    
}
 else {
header("Location:login.php");
exit();
}
$newAddress = $_POST["address"];
$u_id = $_SESSION["userid"];
    
        
        if (empty($newAddress)) {
            $query=$conn->prepare("SELECT address FROM usermaster WHERE u_id = ?");
            

       $query = $conn->prepare("SELECT address FROM usermaster WHERE u_id = ?");
       $query->bind_param("i",$u_id);
       $query->execute();
       $query->bind_result($newAddress);
       $query->fetch();
       $query->close();
            
        } else {
                $query=$conn->prepare("UPDATE usermaster SET address = ? WHERE u_id = ?");
                $query->bind_param("si",$newAddress,$u_id);
                $query->execute();
                $query->close();
        }

        // Fetch items from the cart
        $query= $conn->prepare("SELECT * FROM addtocart WHERE u_id = ?");
        $query->bind_param("i", $u_id);
        $query->execute();
        $result=$query->get_result();
        $query->close();
        $status="Pending";
        $date_array = getdate(); // no argument passed so today's date will be used
        $date=$date_array['year']."/".$date_array['mon']."/".$date_array['mday'];
        while ($row=$result->fetch_assoc()) {
            $query=$conn->prepare("INSERT INTO ordermaster (u_id, m_id, qty, price, address, status, date) VALUES (?, ?, ?, ?,?,?, ?)");
            $query->bind_param("iiiisss",$u_id,$row['m_id'],$row['qty'],$row['price'],$newAddress,$status,$date);
            $query->execute();
            
            $query->close();
        }                           
          
        // Delete cart items after order is placed
            $query=$conn->prepare("DELETE FROM addtocart WHERE u_id = ?");
            $query->bind_param("i",$u_id);
            $query->execute();
            $query->close();
        // Redirect to order confirmation page
            header("Location: thankyou.php");
            exit();

mysqli_close($conn);  
?>
