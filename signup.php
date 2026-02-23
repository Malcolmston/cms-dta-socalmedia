<?php

session_start();

require_once __DIR__ . '/connect.php';

$conn = connect();

$NAME = $_POST['name'];
$USERNAME = $_POST['username'];
$PASSWORD = $_POST['password'];
$ERROR = '';

if (empty($USERNAME) || empty($PASSWORD) || empty($NAME)) {
    $ERROR = "Username, password, and name are required.";
    header("Location: signup.php?error=missing_fields");
    exit;
}

if (has_user($conn, $USERNAME)) {
    $ERROR = "Username already taken.";
    header("Location: signup.php?error=username_taken");
    exit;
}

if (add_user($conn, $NAME, $USERNAME, $PASSWORD)) {
    header("Location: login.php?message=user_created");
    exit;
} else {
    $ERROR = "Unable to add user.";
    header("Location: signup.php?error=unknown");
}
