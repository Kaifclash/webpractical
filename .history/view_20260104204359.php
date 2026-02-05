<?php
// DB CONNECT
$conn = mysqli_connect("localhost","root","","test_db");

// DELETE
if(isset($_GET['del'])){
    mysqli_query($conn,"DELETE FROM users WHERE id=".$_GET['del']);
    header("location:show_edit_delete.php");
}

// UPDATE
if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE userdetail SET 
        username='".$_POST['username']."',
        email='".$_POST['email']."'
        WHERE id=".$_POST['id']);
    header("location:show_edit_delete.php");
}

// EDIT DATA
$edit = null;
if(isset($_GET['edit'])){
    $edit = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT * FROM users WHERE id=".$_GET['edit'])
    );
}

// SHOW DATA
$data = mysqli_query($conn,"SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>CRUD One Page</title>
<style>
table{border-collapse:collapse}
th,td{border:1px solid black;padding:6px}
</style>
</head>
<body>

<h3>Users List</h3>

<table>
<tr>
<th>ID</th><th>Username</th><th>Email</th><th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['email'] ?></td>
<td>
<a href="?edit=<?= $row['id'] ?>">Edit</a> |
<a href="?del=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<br>

<?php if($edit){ ?>
<h3>Edit User</h3>
<form method="post">
<input type="hidden" name="id" value="<?= $edit['id'] ?>">
Username: <input type="text" name="username" value="<?= $edit['username'] ?>"><br><br>
Email: <input type="text" name="email" value="<?= $edit['email'] ?>"><br><br>
<input type="submit" name="update" value="Update">
</form>
<?php } ?>

</body>
</html>
