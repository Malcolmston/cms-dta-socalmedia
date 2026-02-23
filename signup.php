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
    exit;
}
