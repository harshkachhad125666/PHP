<?php
session_start();
$_SESSION['user'] = "Harsh";
echo "Session has been set for user: " . $_SESSION['user'];
?>