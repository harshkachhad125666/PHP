<?php
include "db.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$id"));
?>

<form method="POST">
    Username: <input type="text" name="username" value="<?php echo $data['username']; ?>"><br><br>
    Phone: <input type="text" name="phone" value="<?php echo $data['phone']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo $data['email']; ?>"><br><br>

    <input type="submit" name="update" value="Update">
</form>

<?php
if(isset($_POST['update'])){
    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    mysqli_query($conn, "UPDATE users SET 
        username='$username',
        phone='$phone',
        email='$email'
        WHERE id=$id");

    header("Location: index.php");
}
?>