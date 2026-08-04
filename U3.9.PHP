<?php

if (isset($_POST['login'])) 
    {
    $username = $_POST['username'];
    $password = $_POST['password'];

    setcookie("username", $username, time() + (30 * 24 * 60 * 60), "/"); 
    setcookie("password", $password, time() + (30 * 24 * 60 * 60), "/");
    echo "Cookies have been set for username and password.";
    }

$user = isset($_COOKIE['username']) ? $_COOKIE['username'] : '';
$pass = isset($_COOKIE['password']) ? $_COOKIE['password'] : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Remember Me</title>
</head>
<body>
    <h2> Login Form with Remember Me</h2>
    <form method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?php echo $user; ?>"><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" value="<?php echo $pass; ?>"><br><br>
        <input type="submit" name="login" value="Login">
    </form>
</body>
</html>