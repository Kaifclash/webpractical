<?php
 require("conn.php");
if(isset($_POST["submit"])){


$username = $_POST["user"];
$email = $_POST["email1"];
$phone = $_POST["phno"];
$city= $_POST["city1"];
$gender= $_POST["gender"];




$sql="INSERT INTO userdetail(username,email,phone,city,gender)
VALUES('$username','$email','$phone','$city','$gender')";


$result=mysqli_query($conn,$sql);

if($result){
    echo "<script>alert('babe inserted inside fully ahhh!')</script>";
}
else{
    echo "<script>alert('Fucked up babe cummed inside')</script>";
}

header("Location:register.php?success=1");
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>registertion form</title>
</head>
<body>
    <h2>Registration form</h2>
    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="user" required><br>

        <label>Email:</label><br>
        <input type="email" name="email1" required><br>

        <label>Phone number:</label><br>
        <input type="tel" name="phno" required><br>

        <label>city:</label><br>
        <input type="text" name="city1" required><br>

        <label>Gender:</label><br>
        <input type="radio" name="gender" value="Male" required>Maal
        <input type="radio" name="gender" value="female" required>femaal
        <input type="radio" name="gender" value="other" required>chakka
        <br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
</body>
</html>