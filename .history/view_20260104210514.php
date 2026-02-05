<?php
        require("conn.php");

        $ser="";
        if(isset($_POST["search"])){
            $search=$_POST["search"];
            $sql="SELECT FROM * userdetail WHERE username like '%$search%' ";
        }else{
            $sql="select * from userdetail";
        }
        $result=mysqli_query($conn,$sql);



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view example</title>
</head>
<body>
    <form method="post">
        <input type="text" name="searchbar">
        <input type="submit" name="search" value="Search">
    </form>

    <br>


    <table>
    <tr><th>ID</th><th>Username</th><th>Email</th><th>Phone</th><th>City</th><th>Gender</th></tr>

    <tr>

    </tr>
    </table>
</body>
</html>