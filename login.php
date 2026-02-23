<?php

session_start();

require_once __DIR__ . '/connect.php';

$USERNAME = $_POST['username'];
$PASSWORD = $_POST['password'];

if (empty($USERNAME) || empty($PASSWORD)) {
    echo "Username and password are required.";
    exit;
}




?>
