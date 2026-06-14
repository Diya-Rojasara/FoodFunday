<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}
$servername="localhost";
$db="food";
$username="root";
$password="";
$conn=new mysqli($servername, $username, $password, $db);
if($conn->connect_error)
{
    die("Connection failed ".$conn->connect_error);
}
