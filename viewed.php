<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view</title>
</head>
<body>
    <form method="post">
        <input type="text" name="searchid">
        <input type="submit" name="sbtn" value="Search">
        <input type="submit" name="dbtn" value="Delete">
    </form>
</body>
</html>
<?php
require("conn.php");
if(isset($_POST["sbtn"])){
    $searchid=$_POST["searchid"];
    $sql = "SELECT * FROM userdetail WHERE username LIKE '%$searchid%'";
}else{
    $sql="SELECT * FROM userdetail";
}
$result=mysqli_query($conn,$sql);



if(isset($_POST["dbtn"])){
    $id=$_POST["searchid"];
    $sql="DELETE FROM userdetail where id='$id'";
    $show=mysqli_query($conn,$sql);
    header("Location:viewed.php");
}

echo "<table border=1>";
echo "<tr>
    <th>ID</th>
    <th>USername</th>
    <th>email</th>
    <th>phone</th>
    <th>city</th>
    <th>gender</th>
    <th>action</th>
    </tr>";
    while($row=mysqli_fetch_assoc($result)){
        echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['username']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>".$row['phone']."</td>";
    echo "<td>".$row['city']."</td>";
    echo "<td>".$row['gender']."</td>";
    echo "<td><a href='edit.php?id=".$row['id']."'>edit</td>";    

    echo "</tr>";
    }
    
echo "</table>";
?>