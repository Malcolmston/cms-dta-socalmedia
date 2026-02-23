<?php

session_start();

require_once __DIR__ . '/connect.php';

$conn = connect();

$USERNAME = $_POST['username'];
$PASSWORD = $_POST['password'];
$ERROR = '';

if (empty($USERNAME) || empty($PASSWORD)) {
    $ERROR = "Username and password are required.";
    exit;
}

if (login($conn, $USERNAME, $PASSWORD)) {
    $_SESSION['user'] = $USERNAME;
    header("Location: index.php");
} else {
    $ERROR = "Invalid username or password.";
    exit;
}

?>
