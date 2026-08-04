<?php

$cookie_name = "visitor";
if(!isset($_COOKIE[$cookie_name])) 
    {
        echo "Welcome back ! you are a registered user";
    }
    else 
    {
        setcookie($cookie_name, "user", time() + (86400 * 30), "/");
        echo "Welcome to our website !";
    }
    