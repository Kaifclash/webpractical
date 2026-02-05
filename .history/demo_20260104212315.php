<?php
require "conn.php";

$que = "SELECT * FROM u_data";
$sql = mysqli_query($conn, $que);

echo "<table border='1' cellpadding='10'> ";
echo "<tr>
        <th>Name</th>
        <th>Age</th>
        <th>Number</th>
        <th>Email</th>
        <th>City</th>
    </tr>";
while ($row = mysqli_fetch_assoc($sql)) {
    echo "<tr>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['age'] . "</td>";
    echo "<td>" . $row['number'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['city'] . "</td>";
    echo "</tr>";
}
echo "</table>";