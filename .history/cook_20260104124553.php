<?php
    if(isset($_POST["create"])){
        setcookie("user","clesyy", time()+3600,"/");
        header("Refresh:0");
    }
    if(isset($_POST["delete"])){
        setcookie("user","",time()-3600,"/");
        header("Refresh:0");
    }



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kaifclash</title>
</head>
<body>
    <h2>Cookiee mera cookieee</h2>
    <?php 
    if(isset($_COOKIE["user"])){
        echo "".$_COOKIE["user"]."";
    }else{
        echo "Cookie not found";
    }
    
    ?>

    <form method="post">
        <input type="submit"name="create" value="Create cookie">
        <input type="submit" name="delete" value="Delete cookie">
    </form>
</body>
</html>