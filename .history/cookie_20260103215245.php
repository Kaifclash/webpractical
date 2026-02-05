<?php
// CREATE COOKIE
if(isset($_POST['create'])){
    setcookie("user", "Clessy", time() + 3600, "/");
    // header("Refresh:0");
}

// DELETE COOKIE
if(isset($_POST['delete'])){
    setcookie("user", "", time() - 3600, "/");
//     header("Refresh:0");
 }
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Cookie Practical</title>
</head>
<body>

<h2>PHP Cookie Example (Single Page)</h2>

<!-- DISPLAY COOKIE -->
<?php
if(isset($_COOKIE["user"])){
    echo "<p><b>Cookie Value:</b> " . $_COOKIE["user"] . "</p>";
}else{
    echo "<p><b>No Cookie Found</b></p>";
}
?>

<!-- BUTTONS -->
<form method="post">
    <input type="submit" name="create" value="Create Cookie">
    <input type="submit" name="delete" value="Delete Cookie">
</form>

</body>
</html>
