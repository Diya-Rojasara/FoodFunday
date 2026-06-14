<?php
require 'connect.php';
if(isset($_SESSION["ad_id"]))
{
    header("Location: dashboard.php");
    exit();
}
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $email = trim($_POST["email"]);
    $password=trim($_POST["password"]);
    if(!empty($email) && !empty(($password)))
    {
        $query = $conn->prepare("select ad_id, password from admin where email = ?");
        $query->bind_param("s",$email);
        $query->execute();
        $result=$query->get_result();
        $row = $result->fetch_assoc();
        if($row)
        {
            $ad_id = $row['ad_id'];
            $pass = $row['password'];
            if($password == $pass)
            {
                $_SESSION['ad_id']=$ad_id;
                $_SESSION['email']=$email;
                header("Location: dashboard.php");
                exit();
            }
            else {
                $error = "Invalid username or password";
                
            }
            $query->close();
        }
        
        else
        {
            $error="Invalid username or password";
        }
        
        
    }
    else
    {
            $error="Please fill in both fields";
    }
        
}

?>

<!DOCTYPE html>



<html>

<head>
    <title> Login Form</title>
    <link rel="stylesheet" type="text/css"  href="style.css">
</head>

<body>
    <div class="main">
        <h1>FoodFunday</h1>
        <h3>Welcome To Admin Login</h3>
        <?php if(isset($error)){echo "<p style='color:red'>$error</p>";}?>

        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
            <label for="first">
                Email:
            </label>
            <input type="email" id="email" name="email" 
                placeholder="Enter your Email" required>

            <label for="password">
                Password:
            </label>
            <input type="password" id="password" name="password" 
                placeholder="Enter your Password" required>

            <div class="wrap">
                <button type="submit">
                    Submit
                </button>
            </div>
        </form>
        
       
    </div>
</body>

</html>

