<?php

    require("conn.php");

    if(isset($_POST["submit"])){
        $username=$_POST["username"];
        $email=$_POST["email"];
        $phone=$_POST["phone"];
        $city=$_POST["city"];
        $gender=$_POST["gender"];

        $sql="INSERT INTO userdetail (username,email,phone,city,gender)VALUES('$username','$email','$phone','$city','$gender')";
        $result=mysqli_query($conn,$sql);
        if($result){
            echo "reg isdone";
        }else{
            echo "not done";
        }
        header("Location:log.php");
        
    }


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>registration</title>
</head>
<body>
    <h2>Registration form</h2>
    <form method="post">
        username:<br>
        <input type="text" name="username"><br>
         Email:<br>
        <input type="text" name="email"><br>
         phone:<br>
        <input type="text" name="phone"><br>
         City:<br>
        <input type="text" name="city"><br>
         Gender:<br>
        <input type="text" name="gender"><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
</body>
</html>