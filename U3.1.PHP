
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Cookies</title>
</head>
<body>
    <form method="post" >
        Enter Your Name: <input type="text" name="username">
        Enter password: <input type="password" name="password">
        <input type="submit" name="submit" value="save">
    </form>
</body>
</html>

<?php
if(isset($_POST['submit']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    setcookie("user", $username, time() + (86400 * 30)); 
    echo "Cookie has been set for user: " . $username;
}
?>
