<?php

session_start();

require_once __DIR__ . '/Basic.php';

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    header("Location: dashboard.php");
    exit;
}

$USERNAME = $_POST['username'];
$PASSWORD = $_POST['password'];

if (empty($USERNAME) || empty($PASSWORD)) {
    header("Location: login.php?error=missing_fields");
    exit;
}

$account = new Basic('', '', $USERNAME, $PASSWORD);

if ($account->login()) {
    $_SESSION['user']      = $USERNAME;
    $_SESSION['user_id']   = $account->getUserId();
    $_SESSION['firstname'] = $account->getFirstname();
    $_SESSION['lastname']  = $account->getLastname();
    $_SESSION['role']      = $account->getRole();
    $_SESSION['logged_in'] = true;
    header("Location: dashboard.php");
} else {
    $_SESSION['logged_in'] = false;
    header("Location: login.php?error=invalid_credentials");
    exit;
}
