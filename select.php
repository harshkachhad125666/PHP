<?php
include 'db.php';

$sql = "SELECT * FROM `user`";

$result = mysqli_query($conn, $sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo $row['username'] . "<br>";
        echo $row['email'] . "<br>";
        echo $row['phone'] . "<br>";
    }
} else {
    echo "no data found";
}

mysqli_close($conn);
?>