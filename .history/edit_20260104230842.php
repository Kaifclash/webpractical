<?php
require("conn.php");
$id=$_GET["id"];

$sql="SELECT * FROM userdetail WHERE id='$id'";
$show=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($show);



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        username:<br>
        <input type="text" name="username" value="<?php echo $row['username'];?>"><br>
        email<br>
        <input type="text" name="email" value="<?php echo $row['email'];?>"><br>
        phone<br>
        <input type="text" name="phone" value="<?php echo $row['phone'];?>"><br>
        city<br>
        <input type="text" name="city" value="<?php echo $row['city'];?>"><br>
        Gender<br>
        <input type="text" name="gender" value="<?php echo $row['gender'];?>"><br>
        <input type="submit" name="edit" value="update">



    </form>
</body>
</html>
<?php
if(isset($_POST["edit"])){

    $username=$_POST["username"];   
    $email=$_POST["email"];
    $phone=$_POST["phone"];
    $city=$_POST["city"];
    $gender=$_POST["gender"];   

    $sql="UPDATE userdetail SET username='$username',email='$email',phone='$phone',city='$city',gender='$gender' WHERE id='$id'";
    $show=mysqli_query($conn,$sql);
    header("Location:view.php");
}


?>