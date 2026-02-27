<?php

session_start();

require_once __DIR__ . '/Basic.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$FIRSTNAME = $_POST['firstname'];
$LASTNAME  = $_POST['lastname'];
$USERNAME  = $_POST['username'];
$PASSWORD  = $_POST['password'];
$BDAY      = $_POST['bday'] ?? null;

if (empty($FIRSTNAME) || empty($LASTNAME) || empty($USERNAME) || empty($PASSWORD)) {
    header("Location: index.php?error=missing_fields");
    exit;
}

$account = new Basic($FIRSTNAME, $LASTNAME, $USERNAME, Account::encryptPassword($PASSWORD), $BDAY);

if ($account->hasUser()) {
    $existingId   = $account->getUserId();
    $existingUser = Basic::load($existingId);
    if ($existingUser->isDeleted()) {
        header("Location: index.php?error=account_deleted");
    } else {
        header("Location: index.php?error=username_taken");
    }
    exit;
}

if ($account->signup()) {
    header("Location: index.php?signup=success");
    exit;
} else {
    header("Location: index.php?error=signup_failed");
}
