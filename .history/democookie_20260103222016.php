<?php
//echo "<script>alert('hello')</script>";
if(isset($_POST['create'])){
    setcookie("user","clessy",time()+3600,"/");
    header("Refresh:0");
}
if(isset($_POST['delete'])){
    setcookie("user","",time()- 3600,"/");
    header("Refresh:0");
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cookie example</title>
</head>
<body>
    <h2>Cookie example</h2>
    <?php
    if(isset($_COOKIE["user"])){
        echo "Cookie : ".$_COOKIE["user"]."";
    }
    else{
        echo "no found cookie";
    }    
    ?>
    <form method="post">
        <input type="submit" name="create" value="Create">
        <input type="button" name="delete" value="Delete">
        
    </form>
    
</body>
</html>