<?php

session_start();

require_once __DIR__ . '/Basic.php';

$FIRSTNAME = $_POST['firstname'];
$LASTNAME  = $_POST['lastname'];
$USERNAME  = $_POST['username'];
$PASSWORD  = $_POST['password'];
$BDAY      = $_POST['bday'] ?? null;

if (empty($FIRSTNAME) || empty($LASTNAME) || empty($USERNAME) || empty($PASSWORD)) {
    header("Location: signup.php?error=missing_fields");
    exit;
}

$account = new Basic($FIRSTNAME, $LASTNAME, $USERNAME, $PASSWORD, $BDAY);

if ($account->hasUser()) {
    $existingId   = $account->getUserId();
    $existingUser = Basic::load($existingId);
    if ($existingUser->isDeleted()) {
        header("Location: signup.php?error=account_deleted");
    } else {
        header("Location: signup.php?error=username_taken");
    }
    exit;
}

if ($account->signup()) {
    header("Location: index.php?signup=success");
    exit;
} else {
    header("Location: signup.php?error=signup_failed");
}
