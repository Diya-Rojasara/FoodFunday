<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
require "admin/connect.php";
if(isset($_SESSION["userid"]))
{
    
}
else
{
    header("Location: login.php");
    exit();
}
$u_id=$_SESSION["userid"];
$m_id=$_POST["m_id"];
if(isset($m_id))
{
    $query=$conn->prepare("SELECT qty FROM addtocart WHERE m_id = ? AND u_id = ?");
    $query->bind_param("ii",$m_id,$u_id);
    $query->execute();
    $query->bind_result($qty);
    $query->fetch();
    $query->close();
    if(isset($qty))
    {
    $qty++;
    $query=$conn->prepare("update addtocart set qty=? where m_id=? and u_id=?");
    $query->bind_param("iii",$qty,$m_id,$u_id);
    $query->execute();
    $query->close();
    }
    else
    {
    $qty=1;
    $query=$conn->prepare("SELECT title, price, photo FROM menu WHERE m_id = ?");
    $query->bind_param("i",$m_id);
    $query->execute();
    $result=$query->get_result();
    $row=$result->fetch_assoc(); 
    $query->close();
    $query = $conn->prepare("INSERT INTO addtocart(m_id, qty, u_id, photo, price) VALUES (?, ?, ?, ?, ?)");
    $query->bind_param("iiisi",$m_id,$qty,$u_id,$row['photo'],$row['price']);
    $query->execute();
    $query->close();
    mysqli_close($conn);
    
      
    }
    header("Location:cart.php");
    exit();
    
    
}
?>
   