<?php
require("conn.php");
if(isset($_POST["login"])){
    $username = $_POST["username"];
    $email=$_POST["email"];
    $sql="SELECT * FROM userdetail WHERE username='$username' AND email='$email'";
    $result=mysqli_query($conn,$sql);
    if($result){
        echo "done";
    }    
    else{
        echo "wapas kr";
    }
    header("Location:viewed.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOG</title>
</head>
<body>
    <form method="post">
      Username:<br>  <input type="text" name="username"><br>
      Email:<br>  <input type="text" name="email"><br>
      <input type="submit" name="login" value="login">
    </form>
</body>
</html>