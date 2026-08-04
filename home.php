<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home page</title>
</head>
<body>
    <?php
    session_start();

    if(!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit(); 
    }
    ?>
    <h1>
        <?php echo "Welcome to the Home Page, " . $_SESSION['username']; ?>
    </h1>
    
<a href="logout.php"><button>Logout</button></a></body>
</html>