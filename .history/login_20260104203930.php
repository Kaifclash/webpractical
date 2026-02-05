<?php
    require("conn.php");
    if(isset($_POST["login"])){
        $username=$_POST["username"];
        $email=$_POST["email1"];

        $sql="SELECT * FROM userdetail where username='$username' AND email='$email'";

        $re=mysqli_query($conn,$sql);
        if($re){
            echo "<script>alert('congratulodalasan')</script>";
        }
        else{
            echo "<script>alert('meow meow maa chudgyi')</script>";
        }
        header("Location:view.php");

    }


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login </title>
</head>
<body>
    <h2>Login Form</h2>
    <form method="post">

        <label>User name:</label><br>
        <input type="text" name="username" ><br>
        <label>Email:</label><br>
        <input type="email" name="email1" ><br>
        <input type="submit" value="login" name="login">
    </form>

</body>
</html>