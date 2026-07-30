<?php
setcookie("user", "Harsh", time() - 3600);
header("Location: header.php");
?>