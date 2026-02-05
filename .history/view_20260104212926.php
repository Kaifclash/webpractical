<?php

require("conn.php");
$sql="SELECT * FROM userdetail";
$result=mysqli_query($conn,$sql);

echo "<table style="border=">";
echo "<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>phone</th>
    <th>city</th>
    <th>Gender</th>

    </tr>";
    while($row=mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row["id"]."</td>";
        echo "<td>".$row["username"]."</td>";
        echo "<td>".$row["email"]."</td>";
        echo "<td>".$row["phone"]."</td>";
        echo "<td>".$row["city"]."</td>";
        echo "<td>".$row["gender"]."</td>";

        echo "</tr>";

    }

echo "</table>";

?>