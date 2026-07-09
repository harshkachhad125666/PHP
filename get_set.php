<?php

$name = "Harsh";
echo gettype($name) . "<br>";
$age = 20;
echo gettype($age) . "<br>";


$number = 10.5;
settype($number, "integer");
echo gettype($number) . "<br>";
$name = "Harsh";
settype($name, "double");
echo gettype($name) . "<br>";

?>