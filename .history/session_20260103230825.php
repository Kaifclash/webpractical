<?php
session_start();

    if(isset($_POST["login"])){

        $username=$_POST["username"];

        $_SESSION["user"]=$username;

        header("refresh:0");

    }
    if(isset($_POST["logout"])){
        session_start();
        session_unset();
        session_destroy();
        header("Refresh:0");
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>session</title>
</head>
<body>
    <h2>Session example</h2>
    <form method="post">
       username: <input type="text" name="username" >
       password: <input type="text" name="password">
       <input type="submit" name="login" value="login">
       <input type="submit" name="logout" value="logout">
    </form>
    <?php 
    
    if(isset($_SESSION["user"])){
        echo "".$_SESSION["user"]."";
         }
         else{
            echo "not found";
         }
         ?>
    
</body>
</html>