<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>show</title>
</head>
<body>
    <form method="post">
        <input type="text" name="searchid">
        <input type="submit" name="searchbtn" value="search">
        <input type="submit" name="delete" value="Delete">
    </form>
</body>
</html>




<?php

require("conn.php");

$searchid="";
if(isset($_POST["searchbtn"])){
    $searchid=$_POST["searchid"];
    $sql="SELECT * FROM userdetail WHERE username LIKE '%$searchid%'";
}else{
    $sql="SELECT * FROM userdetail";

}


$result=mysqli_query($conn,$sql);
$id="";
if(isset($_POST["delete"]))
{
    $id=$_POST["searchid"];
    $sql="DELETE FROM userdetail WHERE id=$id";
    $show=mysqli_query($conn,$sql);
    header("Location:view.php");

}

echo "<table border=1>";
echo "<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>phone</th>
    <th>city</th>
    <th>Gender</th>
    <Th>Action</Th>
    </tr>";
    while($row=mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row["id"]."</td>";
        echo "<td>".$row["username"]."</td>";
        echo "<td>".$row["email"]."</td>";
        echo "<td>".$row["phone"]."</td>";
        echo "<td>".$row["city"]."</td>";
        echo "<td>".$row["gender"]."</td>";
        echo "<td><a href='edit.php?id=".$row["id"]."'>edit</a></td>";
        echo "</tr>";

    }

echo "</table>";
?>