<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "myfirstdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM book";
$result = $conn->query($sql);


if ($res = mysqli_query($conn, $sql)) {
    if (mysqli_num_rows($res) > 0) {
        echo "<table>";
        echo "<tr>";
        echo "<th>IBSN</th>";
        echo "<th>Name</th>";
        echo "<th>Type</th>";
        echo "<th>Price</th>";
        echo "</tr>";
        while ($row = mysqli_fetch_array($res)) {
            echo "<tr>";
            echo "<td>".$row['IBSN']."</td>";
            echo "<td>".$row['Name']."</td>";
            echo "<td>".$row['Type']."</td>";
            echo "<td>".$row['Price']."</td>";
            echo "</tr>";
        }
        echo "</table>";
        mysqli_free_result($res);
    }
    else {
        echo "No matching records are found.";
    }
}
else {
    echo "ERROR: Could not able to execute $sql. "
                                .mysqli_error($conn);
}


$conn->close();

?>