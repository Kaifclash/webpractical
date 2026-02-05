<?php

require("conn.php");
$sql="SELECT * FROM userdetail";
$result=mysqli_query($conn,$sql);

echo "<table>";
echo "<tr>
    <th>ID</th>

    </tr>";

echo "</table>";

?>