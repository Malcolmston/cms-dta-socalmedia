<?php

session_start();

$USERNAME = $_POST['username'];
$PASSWORD = $_POST['password'];

if (empty($USERNAME) || empty($PASSWORD)) {
    echo "Username and password are required.";
    exit;
}



?>
