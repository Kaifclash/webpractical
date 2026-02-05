<?php 
if(isset($_COOKIE['create'])){
    setcookie("name","dong xian",time()+3600,"/");
    // header(Refresh 0);
}
if(isset($_COOKIE["delete"])){
    setcookie("name","",time()-3600,"/");
    // header(Refresh 0);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="#" method="post">
        <p>Look at my cookie :</p>
        <?php
        if(isset($_COOKIE["name"])){
            echo $_COOKIE["name"];
        }{
            echo "cookie not found";
        }
        
        ?>
        <input type="submit" value="create" name="create">
        <input type="submit" value="delete" name="delete">
    </form>
</body>
</html>