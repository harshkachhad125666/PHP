<?php
if (isset($_COOKIE['user'])) {
   echo"Name : " . $_COOKIE['user'];
} else {
   echo "Cookie is not set.";
}
?>