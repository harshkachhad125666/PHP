<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>User Form</title>
    <style>
        img { border-radius: 50%; }
    </style>
</head>
<body>

<h2>Add User</h2>

<form method="POST" enctype="multipart/form-data">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Confirm Password: <input type="password" name="cpassword" required><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Email: <input type="email" name="email"><br><br>
    Profile: <input type="file" name="profile"><br><br>

    <input type="submit" name="submit" value="Save">
</form>

<?php
if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    if($password != $cpassword){
        echo "Passwords do not match!";
    } else {

        $file = $_FILES['profile']['name'];
        $temp = $_FILES['profile']['tmp_name'];
        $folder = "uploads/".$file;
        move_uploaded_file($temp, $folder);

        $sql = "INSERT INTO users (username, password, phone, email, profile)
                VALUES ('$username','$password','$phone','$email','$file')";

        mysqli_query($conn, $sql);
        echo "Data Inserted!";
    }
}
?>

<hr>

<h2>User List</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Profile</th>
    <th>Username</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM users");

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $row['id']; ?></td>

    <td>
        <img src="uploads/<?php echo $row['profile']; ?>" width="50" height="50">
    </td>

    <td><?php echo $row['username']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['email']; ?></td>

    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>