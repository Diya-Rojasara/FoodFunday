<?php
include "connect.php";
$o_id = $_POST["o_id"];
$status =$_POST["status"];

        if (!empty($o_id) && !empty($status)) {
            $query = $conn->prepare("UPDATE ordermaster SET status = ? WHERE o_id = ?");
            $query->bind_param("si",$status,$o_id);
            $query->execute();
            $query->close();
        }
header("Location:orderview.php");
exit();
mysqli_close($conn);
?>