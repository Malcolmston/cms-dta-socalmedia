<?php

session_start();

require_once __DIR__ . '/connect.php';

$conn = connect();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true) {
    header("Location: dashboard.php");
    exit;
}


$USERNAME = $_POST['username'];
$PASSWORD = $_POST['password'];
$ERROR = '';

if (empty($USERNAME) || empty($PASSWORD)) {
    $ERROR = "Username and password are required.";
    header("Location: login.php?error=missing_fields");
    exit;
}

if (login($conn, $USERNAME, $PASSWORD)) {
    $_SESSION['user'] = $USERNAME;
    $_SESSION['logged_in'] = true;
    header("Location: dashboard.php");
} else {
    $ERROR = "Invalid username or password.";
    $_SESSION['logged_in'] = false;

    header("Location: login.php?error=invalid_credentials");
    exit;
}

